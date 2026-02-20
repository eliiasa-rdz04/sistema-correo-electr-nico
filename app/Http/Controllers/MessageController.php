<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\MessageAttachment;
use App\Models\Folder; // ⬅️ NUEVO
use App\Models\MessageFolderPlacement; // ⬅️ NUEVO
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    /**
     * Listar mensajes por bandeja: inbox | sent | archived
     * + búsqueda por folio / oficio_number (?q=...)
     * + Inbox NO muestra los que el usuario ya movió a alguna carpeta
     */
    public function index(Request $request, string $folder = 'inbox')
    {
        $user   = Auth::user();
        $search = trim((string) $request->query('q', ''));

        $query = match ($folder) {
            'sent' => Message::with(['recipient'])
                ->where('sender_id', $user->id),

            'archived' => Message::with(['sender'])
                ->where('recipient_id', $user->id)
                ->whereNotNull('archived_at'),

            default => Message::with(['sender'])
                ->where('recipient_id', $user->id)
                ->whereNull('archived_at')
                // ⬇️ excluir los ya colocados en alguna carpeta del usuario
                ->whereDoesntHave('placements', fn ($q) => $q->where('user_id', $user->id)),
        };

        // 🔎 Filtro por Folio o Número de oficio
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('folio', 'like', "%{$search}%")
                  ->orWhere('oficio_number', 'like', "%{$search}%");
            });
        }

        $messages = $query->latest()->paginate(12)->withQueryString();

        return view('mail.index', [
            'folder'   => $folder,
            'messages' => $messages,
            'search'   => $search,
        ]);
    }

    /**
     * Formulario de redacción
     */
    public function create()
    {
        return view('mail.compose', ['folder' => 'compose']);
    }

    /**
     * Guardar (enviar) mensaje + adjuntos (robusto)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'to'            => ['required','email'],
            'folio'         => ['nullable','string','max:50'],
            'solicitante'   => ['nullable','string','max:120'],
            'oficio_number' => ['nullable','string','max:50'],
            'subject'       => ['required','string','max:180'],
            'body'          => ['required','string'],
            'attachments'   => ['nullable','array','max:5'],
            'attachments.*' => ['nullable','file','max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png,webp,zip,rar,7z'
            ],
        ]);

        // Destinatario debe existir
        $recipient = User::where('email', $data['to'])->first();
        if (!$recipient) {
            return back()->withErrors(['to' => 'El destinatario no está registrado en el sistema.'])->withInput();
        }

        // Crear el mensaje
        $message = Message::create([
            'sender_id'     => Auth::id(),
            'recipient_id'  => $recipient->id,
            'folio'         => $data['folio'] ?? null,
            'solicitante'   => $data['solicitante'] ?? null,
            'oficio_number' => $data['oficio_number'] ?? null,
            'subject'       => $data['subject'],
            'body'          => $data['body'],
        ]);

        // Adjuntos
        $files = Arr::wrap($request->file('attachments'));
        foreach ($files as $file) {
            if (!$file) continue;

            $err = $file->getError();
            if ($err !== UPLOAD_ERR_OK) {
                $msg = $this->mapUploadError($err, $file->getClientOriginalName());
                Log::warning('Upload falló', ['code' => $err, 'name' => $file->getClientOriginalName()]);
                return back()->withErrors(['attachments' => $msg])->withInput();
            }

            $path = $file->store("attachments/{$message->id}");

            MessageAttachment::create([
                'message_id'    => $message->id,
                'original_name' => $file->getClientOriginalName(),
                'stored_path'   => $path,
                'mime'          => $file->getMimeType(),
                'size'          => $file->getSize(),
            ]);
        }

        return redirect()->route('mail.index', ['folder' => 'sent'])->with('ok', 'Mensaje enviado internamente.');
    }

    /**
     * Ver mensaje (marca como leído si corresponde) + info de carpetas
     */
    public function show(Message $message)
    {
        $userId = Auth::id();

        // Solo remitente o destinatario
        abort_unless(in_array($userId, [$message->sender_id, $message->recipient_id]), 403);

        // Marcar leído si soy el destinatario
        if ($message->recipient_id === $userId && !$message->read_at) {
            $message->update(['read_at' => now()]);
        }

        $message->load(['sender','recipient','attachments']);

        // Carpetas del usuario (jerárquicas) y colocación actual del mensaje
        $folders   = Folder::with('children')
                        ->where('user_id', $userId)
                        ->whereNull('parent_id')
                        ->get();

        $placement = MessageFolderPlacement::where('message_id', $message->id)
                        ->where('user_id', $userId)
                        ->first();

        return view('mail.show', compact('message','folders','placement'));
    }

    /**
     * Archivar mensaje (solo destinatario)
     */
    public function archive(Message $message)
    {
        abort_unless(Auth::id() === $message->recipient_id, 403);
        $message->update(['archived_at' => now()]);
        return back()->with('ok', 'Mensaje archivado.');
    }

    /**
     * Restaurar de archivados (solo destinatario)
     */
    public function unarchive(Message $message)
    {
        abort_unless(Auth::id() === $message->recipient_id, 403);
        $message->update(['archived_at' => null]);
        return back()->with('ok', 'Mensaje restaurado a la bandeja de entrada.');
    }

    /**
     * Mover mensaje a carpeta (solo destinatario)
     */
    public function moveToFolder(Request $request, Message $message)
    {
        abort_unless(Auth::id() === $message->recipient_id, 403);

        $data = $request->validate([
            'folder_id' => ['required','exists:folders,id'],
        ]);

        // Validar que la carpeta sea del usuario autenticado
        $folder = Folder::where('id', $data['folder_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        MessageFolderPlacement::updateOrCreate(
            ['message_id' => $message->id, 'user_id' => Auth::id()],
            ['folder_id'  => $folder->id]
        );

        return back()->with('ok', 'Mensaje movido a la carpeta.');
    }

    /**
     * Quitar mensaje de carpeta (regresa a Inbox)
     */
    public function removeFromFolder(Message $message)
    {
        abort_unless(Auth::id() === $message->recipient_id, 403);

        MessageFolderPlacement::where('message_id', $message->id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('ok', 'Mensaje regresó a la bandeja de entrada.');
    }

    /**
     * Descargar adjunto
     */
    public function downloadAttachment(Message $message, MessageAttachment $attachment)
    {
        $userId = Auth::id();

        // Autorización
        abort_unless(in_array($userId, [$message->sender_id, $message->recipient_id]), 403);
        abort_unless($attachment->message_id === $message->id, 404);

        $disk = config('filesystems.default', 'local');
        if (!Storage::disk($disk)->exists($attachment->stored_path)) {
            abort(404);
        }

        return Storage::disk($disk)->download(
            $attachment->stored_path,
            $attachment->original_name,
            ['Content-Type' => $attachment->mime ?? 'application/octet-stream']
        );
    }

    /**
     * Mensaje legible para códigos de upload PHP.
     */
    private function mapUploadError(int $code, string $name): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE   => "‘{$name}’ excede el límite del servidor (upload_max_filesize).",
            UPLOAD_ERR_FORM_SIZE  => "‘{$name}’ excede el límite del formulario (MAX_FILE_SIZE).",
            UPLOAD_ERR_PARTIAL    => "‘{$name}’ se subió parcialmente.",
            UPLOAD_ERR_NO_FILE    => "No seleccionaste archivo.",
            UPLOAD_ERR_NO_TMP_DIR => "No hay carpeta temporal en el servidor.",
            UPLOAD_ERR_CANT_WRITE => "Fallo al guardar ‘{$name}’ en disco (permisos).",
            UPLOAD_ERR_EXTENSION  => "Una extensión detuvo la carga de ‘{$name}’.",
            default               => "No se pudo cargar ‘{$name}’ (código {$code}).",
        };
    }
}
