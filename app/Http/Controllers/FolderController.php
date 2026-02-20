<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Message;
use App\Models\MessageFolderPlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FolderController extends Controller
{
    // Página para crear/renombrar/eliminar
    public function index()
    {
        $roots = Folder::with('children')->where('user_id', Auth::id())->whereNull('parent_id')->get();
        $all   = Folder::where('user_id', Auth::id())->orderBy('name')->get();
        return view('folders.index', compact('roots','all'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required','string','max:120'],
            'parent_id' => ['nullable','exists:folders,id'],
        ]);
        if (!empty($data['parent_id'])) {
            // Asegurar que el padre es del mismo usuario
            abort_unless(Folder::where('id',$data['parent_id'])->where('user_id',Auth::id())->exists(), 403);
        }
        Folder::create([
            'user_id'   => Auth::id(),
            'name'      => $data['name'],
            'parent_id' => $data['parent_id'] ?? null,
        ]);
        return back()->with('ok','Carpeta creada.');
    }

    public function update(Request $request, Folder $folder)
    {
        abort_unless($folder->user_id === Auth::id(), 403);
        $data = $request->validate(['name' => ['required','string','max:120']]);
        $folder->update(['name'=>$data['name']]);
        return back()->with('ok','Carpeta renombrada.');
    }

    public function destroy(Folder $folder)
    {
        abort_unless($folder->user_id === Auth::id(), 403);
        $folder->delete(); // cascada borra subcarpetas y placements → mensajes vuelven a Inbox
        return back()->with('ok','Carpeta eliminada.');
    }

    // Listar mensajes dentro de una carpeta
    public function show(Folder $folder)
    {
        abort_unless($folder->user_id === Auth::id(), 403);

        $messages = Message::with('sender')
            ->where('recipient_id', Auth::id())
            ->whereHas('placements', function($q) use ($folder) {
                $q->where('user_id', Auth::id())->where('folder_id', $folder->id);
            })
            ->latest()->paginate(12)->withQueryString();

        // Para sidebar activo
        $folderActive = $folder->id;

        return view('mail.index', [
            'folder'      => 'custom',  // marcador
            'folderActive'=> $folderActive,
            'messages'    => $messages,
        ]);
    }
}
