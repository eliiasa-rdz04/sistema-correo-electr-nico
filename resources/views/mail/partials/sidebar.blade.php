<aside class="w-64 bg-white border-r">
  <div class="p-4">
    <h2 class="text-lg font-semibold text-pjGreen">Correo Interno</h2>
  </div>

  @php
    $isDrafts = request()->is('drafts') || request()->is('drafts/*');
  @endphp

  {{-- Navegación principal --}}
  <nav class="p-2 space-y-1">
    <a href="{{ route('mail.index',['folder'=>'inbox']) }}"
       class="flex items-center gap-3 px-3 py-2 rounded-lg {{ (($folder ?? 'inbox')==='inbox' && !$isDrafts) ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
      📥 Bandeja de entrada
    </a>

    <a href="{{ route('mail.index',['folder'=>'sent']) }}"
       class="flex items-center gap-3 px-3 py-2 rounded-lg {{ (($folder ?? '')==='sent') ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
      📤 Enviados
    </a>

    <a href="{{ route('mail.index',['folder'=>'archived']) }}"
       class="flex items-center gap-3 px-3 py-2 rounded-lg {{ (($folder ?? '')==='archived') ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
      🗂️ Archivados
    </a>

    <a href="{{ route('drafts.index') }}"
       class="flex items-center gap-3 px-3 py-2 rounded-lg {{ $isDrafts ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
      📝 Borradores
    </a>

    <a href="{{ route('mail.create') }}"
       class="mt-3 w-full inline-flex items-center justify-center btn-guindo">
      ✉️ Redactar
    </a>
  </nav>

  {{-- ====== Carpetas personalizadas ====== --}}
  @php
    $roots = \App\Models\Folder::with('children')
              ->where('user_id', auth()->id())
              ->whereNull('parent_id')
              ->get();
    $activeCustom = $folderActive ?? null; // pasado desde FolderController@show
  @endphp

  <div class="mt-4">
    <div class="px-3 text-xs uppercase text-gray-500">Carpetas</div>

    <ul class="mt-1 space-y-1">
      @include('mail.partials.folder-tree', [
        'nodes' => $roots,
        'level' => 0,
        'activeCustom' => $activeCustom
      ])
    </ul>

    <a href="{{ route('folders.index') }}" class="block mt-2 text-sm text-gray-600 hover:underline px-3">
      Administrar carpetas
    </a>
  </div>

  {{-- ====== Secciones ====== --}}
  <div class="mt-4">
    <div class="px-3 text-xs uppercase text-gray-500">Secciones</div>
    <nav class="mt-1 space-y-1">
      <a href="{{ route('sec.sistemas') }}"
         class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('sec.sistemas') ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        🖥️ <span>Sistemas</span>
      </a>

      <a href="{{ route('sec.redes') }}"
         class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('sec.redes') ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        🌐 <span>Redes</span>
      </a>

      <a href="{{ route('sec.soporte') }}"
         class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('sec.soporte') ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        🛠️ <span>Soporte técnico</span>
      </a>

      <a href="{{ route('sec.pool') }}"
         class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('sec.pool') ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        📢 <span>Pool general</span>
      </a>

      <a href="{{ route('sec.manual') }}"
         class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('sec.manual') ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        📘 <span>Ver manual de usuario</span>
      </a>
    </nav>
  </div>
</aside>
