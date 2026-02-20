<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Administrar carpetas</h2>
  </x-slot>

  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border">
      @if(session('ok'))
        <div class="mb-4 text-sm text-green-700">{{ session('ok') }}</div>
      @endif

      <form method="POST" action="{{ route('folders.store') }}" class="flex items-end gap-3">
        @csrf
        <div>
          <label class="block text-sm font-semibold">Nombre</label>
          <input name="name" class="border rounded p-2" required>
          @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>
        <div>
          <label class="block text-sm font-semibold">Dentro de</label>
          <select name="parent_id" class="border rounded p-2">
            <option value="">(Raíz)</option>
            @foreach($all as $f)
              <option value="{{ $f->id }}">{{ $f->name }}</option>
            @endforeach
          </select>
        </div>
        <button class="btn-primary">Crear</button>
      </form>

      <hr class="my-6">
      <h3 class="font-semibold mb-2">Estructura</h3>
      @include('mail.partials.folder-tree', ['nodes' => $roots, 'level' => 0, 'activeCustom' => null])

      <hr class="my-6">
      <h3 class="font-semibold mb-2">Renombrar / Eliminar</h3>
      <div class="space-y-2">
        @foreach($all as $f)
          <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('folders.update', $f) }}" class="flex items-center gap-2">
              @csrf @method('PUT')
              <input name="name" class="border rounded p-1" value="{{ $f->name }}">
              <button class="btn-primary">Renombrar</button>
            </form>
            <form method="POST" action="{{ route('folders.destroy', $f) }}"
                  onsubmit="return confirm('¿Eliminar carpeta y su contenido?');">
              @csrf @method('DELETE')
              <button class="btn-primary">Eliminar</button>
            </form>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</x-app-layout>
