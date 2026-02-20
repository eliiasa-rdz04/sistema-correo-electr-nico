<x-app-layout>
  <div class="flex">
    @include('mail.partials.sidebar')

    <main class="flex-1 p-6">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">
          @php
            $title = match($folder){
              'sent' => 'Enviados',
              'archived' => 'Archivados',
              default => 'Bandeja de Entrada',
            };
          @endphp
          {{ $title }}
        </h1>
        @if(session('ok'))
          <span class="badge-guindo">{{ session('ok') }}</span>
        @endif
      </div>

      {{-- 🔎 Formulario de búsqueda por Folio / Número de Oficio --}}
      <form method="GET"
            action="{{ route('mail.index', ['folder' => $folder]) }}"
            class="flex items-center gap-2 mb-4">
        <input type="text"
               name="q"
               value="{{ $search ?? '' }}"
               placeholder="Buscar por Folio u Oficio..."
               class="border rounded-lg p-2 w-full sm:w-80"
               autocomplete="off">
        <button class="btn-primary">Buscar</button>
        @if(!empty($search))
          <a href="{{ route('mail.index', ['folder' => $folder]) }}"
             class="underline text-sm text-gray-600 hover:text-gray-900">
            Limpiar
          </a>
        @endif
      </form>

      {{-- Listado en tarjetas --}}
      <div class="space-y-2">
        @forelse($messages as $m)
          @php
            $isInbox = ($folder ?? 'inbox') === 'inbox';
            $unread  = $isInbox && is_null($m->read_at);
          @endphp

          <a href="{{ route('mail.show', $m) }}"
             class="block p-4 rounded-lg border transition-colors
                    {{ $unread ? 'bg-green-50 border-green-300 hover:bg-green-100' : 'bg-white hover:bg-gray-50' }}">

            <div class="flex justify-between">
              <div class="font-semibold text-gray-800">
                @if(($folder ?? 'inbox') === 'sent')
                  Para: {{ $m->recipient->name }} ({{ $m->recipient->email }})
                @else
                  De: {{ $m->sender->name }} ({{ $m->sender->email }})
                @endif
              </div>
              <div class="text-sm text-gray-500">
                {{ $m->created_at->format('d/m/Y H:i') }}
              </div>
            </div>

            <div class="text-pjBlue font-medium">{{ $m->subject }}</div>

            {{-- Resumen del cuerpo (sin HTML) --}}
            <div class="text-gray-600">
              {{ \Illuminate\Support\Str::limit(strip_tags($m->body), 140) }}
            </div>

            {{-- Chips extra (folio / oficio) + estado --}}
            <div class="flex flex-wrap gap-2 mt-2 text-xs">
              @isset($m->folio)
                @if($m->folio)
                  <span class="px-2 py-0.5 border rounded bg-gray-50">Folio: {{ $m->folio }}</span>
                @endif
              @endisset

              @isset($m->oficio_number)
                @if($m->oficio_number)
                  <span class="px-2 py-0.5 border rounded bg-gray-50">Oficio: {{ $m->oficio_number }}</span>
                @endif
              @endisset

              @if($unread)
                <span class="px-2 py-0.5 rounded-full bg-green-600 text-white">Nuevo</span>
              @endif
            </div>
          </a>
        @empty
          <div class="p-8 text-center text-gray-500">
            @if(!empty($search))
              No hay resultados para “{{ $search }}”.
            @else
              Sin mensajes en esta bandeja.
            @endif
          </div>
        @endforelse
      </div>

      <div class="mt-4">
        {{ $messages->links() }}
      </div>
    </main>
  </div>
</x-app-layout>
