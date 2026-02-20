<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\MessageDraft;
use App\Models\MessageDraftAttachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DraftController extends Controller
{
    public function index()
    {
        $drafts = MessageDraft::where('author_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('drafts.index', compact('drafts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'to'            => ['nullable','email'],
            'folio'         => ['nullable','string','max:50'],
            'solicitante'   => ['nullable','string','max:120'],
            'oficio_number' => ['nullable','string','max:50'],
            'subject'       => ['nullable','string','max:180'],
            'body'          => ['nullable','string'],
            'attachments'   => ['nullable','array','max:5'],
            'attachments.*' => ['nullable','file','max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png,webp,zip,rar,7z'],
        ]);

        $draft = MessageDraft::create([
            'author_id'     => Auth::id(),
            'to_email'      => $data['to'] ?? null,
            'folio'         => $data['folio'] ?? null,
            'solicitante'   => $data['solicitante'] ?? null,
            'oficio_number' => $data['oficio_number'] ?? null,
            'subject'       => $data['subject'] ?? null,
            'body'          => $data['body'] ?? null,
        ]);

        $files = Arr::wrap($request->file('attachments'));
        foreach ($files as $file) {
            if (!$file) continue;
            $err = $file->getError();
            if ($err !== UPLOAD_ERR_OK) {
                Log::warning('Upload borrador falló', ['code'=>$err, 'name'=>$file->getClientOriginalName()]);
                return back()->withErrors(['attachments' => "No se pudo cargar “{$file->getClientOriginalName()}” (código {$err})."])->withInput();
            }

            $storedName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs("drafts/{$draft->id}", $storedName);

            MessageDraftAttachment::create([
                'message_draft_id' => $draft->id,
                'original_name'    => $file->getClientOriginalName(),
                'stored_path'      => $path,
                'mime'             => $file->getMimeType(),
                'size'             => $file->getSize(),
            ]);
        }

        return redirect()->route('drafts.index')->with('ok', 'Borrador guardado.');
    }

    public function edit(MessageDraft $draft)
    {
        abort_unless($draft->author_id === Auth::id(), 403);
        $draft->load('attachments');
        return view('drafts.edit', compact('draft'));
    }

    public function update(Request $request, MessageDraft $draft)
    {
        abort_unless($draft->author_id === Auth::id(), 403);

        $data = $request->validate([
            'to'            => ['nullable','email'],
            'folio'         => ['nullable','string','max:50'],
            'solicitante'   => ['nullable','string','max:120'],
            'oficio_number' => ['nullable','string','max:50'],
            'subject'       => ['nullable','string','max:180'],
            'body'          => ['nullable','string'],
            'attachments'   => ['nullable','array','max:5'],
            'attachments.*' => ['nullable','file','max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png,webp,zip,rar,7z'],
        ]);

        $draft->update([
            'to_email'      => $data['to'] ?? null,
            'folio'         => $data['folio'] ?? null,
            'solicitante'   => $data['solicitante'] ?? null,
            'oficio_number' => $data['oficio_number'] ?? null,
            'subject'       => $data['subject'] ?? null,
            'body'          => $data['body'] ?? null,
        ]);

        // Adjuntar archivos nuevos
        $files = Arr::wrap($request->file('attachments'));
        foreach ($files as $file) {
            if (!$file) continue;
            $err = $file->getError();
            if ($err !== UPLOAD_ERR_OK) {
                return back()->withErrors(['attachments' => "No se pudo cargar “{$file->getClientOriginalName()}” (código {$err})."]);
            }
            $storedName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs("drafts/{$draft->id}", $storedName);

            MessageDraftAttachment::create([
                'message_draft_id' => $draft->id,
                'original_name'    => $file->getClientOriginalName(),
                'stored_path'      => $path,
                'mime'             => $file->getMimeType(),
                'size'             => $file->getSize(),
            ]);
        }

        return redirect()->route('drafts.edit', $draft)->with('ok', 'Borrador actualizado.');
    }

    public function send(MessageDraft $draft)
    {
        abort_unless($draft->author_id === Auth::id(), 403);

        // Validar que exista destinatario con ese email
        $recipient = $draft->to_email ? User::where('email', $draft->to_email)->first() : null;
        if (!$recipient) {
            return back()->withErrors(['to' => 'El destinatario no está registrado.'])->withInput();
        }

        // Crear mensaje real
        $message = Message::create([
            'sender_id'     => Auth::id(),
            'recipient_id'  => $recipient->id,
            'folio'         => $draft->folio,
            'solicitante'   => $draft->solicitante,
            'oficio_number' => $draft->oficio_number,
            'subject'       => $draft->subject ?? '(Sin asunto)',
            'body'          => $draft->body ?? '',
        ]);

        // Mover/copiar adjuntos del borrador al mensaje
        $disk = config('filesystems.default');
        $draft->load('attachments');
        foreach ($draft->attachments as $a) {
            if (!Storage::disk($disk)->exists($a->stored_path)) {
                continue;
            }
            $newName = Str::uuid()->toString().'.'.pathinfo($a->original_name, PATHINFO_EXTENSION);
            $newPath = "attachments/{$message->id}/{$newName}";

            // Copiar y luego borrar el original
            Storage::disk($disk)->copy($a->stored_path, $newPath);

            MessageAttachment::create([
                'message_id'    => $message->id,
                'original_name' => $a->original_name,
                'stored_path'   => $newPath,
                'mime'          => $a->mime,
                'size'          => $a->size,
            ]);

            Storage::disk($disk)->delete($a->stored_path);
            $a->delete();
        }

        // Eliminar el borrador
        $draft->delete();

        return redirect()->route('mail.index', ['folder' => 'sent'])->with('ok', 'Borrador enviado.');
    }

    public function destroy(MessageDraft $draft)
    {
        abort_unless($draft->author_id === Auth::id(), 403);
        // borrar archivos físicos
        $disk = config('filesystems.default');
        foreach ($draft->attachments as $a) {
            Storage::disk($disk)->delete($a->stored_path);
        }
        // borrar carpeta del borrador (si está vacía)
        Storage::disk($disk)->deleteDirectory("drafts/{$draft->id}");
        $draft->delete();

        return redirect()->route('drafts.index')->with('ok', 'Borrador eliminado.');
    }

    public function downloadAttachment(MessageDraft $draft, MessageDraftAttachment $attachment)
    {
        abort_unless($draft->author_id === Auth::id(), 403);
        abort_unless($attachment->message_draft_id === $draft->id, 404);

        $disk = config('filesystems.default');
        if (!Storage::disk($disk)->exists($attachment->stored_path)) {
            abort(404);
        }

        return Storage::disk($disk)->download(
            $attachment->stored_path,
            $attachment->original_name,
            ['Content-Type' => $attachment->mime ?? 'application/octet-stream']
        );
    }
}
