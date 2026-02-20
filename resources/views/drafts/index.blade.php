<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Borradores</h2></x-slot>
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-gray-100 rounded-xl">
      <div class="flex">
        @include('mail.partials.sidebar')

        <main class="flex-1 p-6">
          @if(session('ok'))
            <div class="mb-4 badge bg-guindo">{{ session('ok') }}</div>
          @endif

          <div class="bg-white rounded-xl shadow-sm border divide-y">
            @forelse($drafts as $d)
              <div class="p-4 flex items-center justify-between">
                <div class="min-w-0">
                  <div class="font-semibold text-gray-800">
                    {{ $d->subject ?? '(Sin asunto)' }}
                  </div>
                  <div class="text-sm text-gray-600">
                    Folio: {{ $d->folio ?? '-' }} • Oficio: {{ $d->oficio_number ?? '-' }} • Para: {{ $d->to_email ?? '(sin destinatario)' }}
                  </div>
                </div>
                <div class="flex gap-2">
                  <a class="btn-primary" href="{{ route('drafts.edit', $d) }}">Editar</a>
                  <form method="POST" action="{{ route('drafts.send', $d) }}">
                    @csrf
                    <button class="btn-guindo">Enviar</button>
                  </form>
                  <form method="POST" action="{{ route('drafts.destroy', $d) }}" onsubmit="return confirm('¿Eliminar borrador?')">
                    @csrf @method('DELETE')
                    <button class="btn-primary">Eliminar</button>
                  </form>
                </div>
              </div>
            @empty
              <div class="p-10 text-center text-gray-500">No tienes borradores.</div>
            @endforelse
          </div>

          <div class="mt-4">{{ $drafts->links() }}</div>
        </main>
      </div>
    </div>
  </div>
</x-app-layout>
