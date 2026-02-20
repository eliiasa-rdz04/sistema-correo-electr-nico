{{-- resources/views/mail/show.blade.php --}}
<x-app-layout>
  <div class="flex">
    @include('mail.partials.sidebar')

    <main class="flex-1 p-6">
      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <div class="flex items-start justify-between">
          <div>
            <h1 class="text-xl font-bold text-pjBlue">{{ $message->subject }}</h1>
            <p class="text-sm text-gray-600 mt-1">
              De: {{ $message->sender->name }} ({{ $message->sender->email }}) • 
              Para: {{ $message->recipient->name }} ({{ $message->recipient->email }})
            </p>
            <p class="text-xs text-gray-500">{{ $message->created_at->format('d/m/Y H:i') }}</p>

            {{-- Meta datos del mensaje --}}
            <div class="mt-2 text-sm text-gray-700">
              @if($message->folio)
                <span class="inline-block bg-gray-100 border rounded px-2 py-1 mr-2">
                  Folio: <strong>{{ $message->folio }}</strong>
                </span>
              @endif
              @if($message->solicitante)
                <span class="inline-block bg-gray-100 border rounded px-2 py-1 mr-2">
                  Solicitante: <strong>{{ $message->solicitante }}</strong>
                </span>
              @endif
              @if($message->oficio_number)
                <span class="inline-block bg-gray-100 border rounded px-2 py-1">
                  Oficio: <strong>{{ $message->oficio_number }}</strong>
                </span>
              @endif
            </div>
          </div>

          @if(auth()->id() === $message->recipient_id)
            <form method="POST" action="{{ $message->archived_at ? route('mail.unarchive', $message) : route('mail.archive', $message) }}">
              @csrf
              <button class="btn-primary">
                {{ $message->archived_at ? 'Restaurar' : 'Archivar' }}
              </button>
            </form>
          @endif
        </div>

        {{-- Selector de carpeta (solo destinatario) --}}
        @if(auth()->id() === $message->recipient_id)
          <div class="mt-4 flex items-center gap-2">
            <form method="POST" action="{{ route('mail.move', $message) }}" class="flex items-center gap-2">
              @csrf
              <select name="folder_id" class="border rounded p-2">
                @include('mail.partials.folder-options', ['nodes' => $folders, 'level' => 0])
              </select>
              <button class="btn-primary">Mover</button>
            </form>

            @if($placement)
              <form method="POST" action="{{ route('mail.removeFolder', $message) }}">
                @csrf
                <button class="btn-primary">Quitar de carpeta</button>
              </form>
            @endif
          </div>
        @endif

        <hr class="my-4">

        {{-- Cuerpo del mensaje --}}
        <div class="prose max-w-none">
          {!! nl2br(e($message->body)) !!}
        </div>

        {{-- Adjuntos (visible para remitente y destinatario) --}}
        <hr class="my-4">
        @if($message->attachments->count())
          <div class="mt-4">
            <h3 class="font-semibold text-pjBlue mb-2">Adjuntos</h3>
            <ul class="space-y-2">
              @foreach($message->attachments as $a)
                <li class="flex items-center justify-between bg-gray-50 p-3 rounded-lg border">
                  <div>
                    <div class="font-medium">{{ $a->original_name }}</div>
                    <div class="text-xs text-gray-500">
                      {{ number_format($a->size / 1024, 1) }} KB
                      @if($a->mime) • {{ $a->mime }} @endif
                    </div>
                  </div>
                  <a href="{{ route('mail.attachment.download', [$message, $a]) }}" class="btn-primary">
                    Descargar
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        {{-- Botón Responder (solo para el destinatario) --}}
        @if(auth()->id() === $message->recipient_id)
          <hr class="my-6">
          <a class="btn-guindo" href="{{ route('mail.create') }}?to={{ urlencode($message->sender->email) }}&subject={{ urlencode('Re: '.$message->subject) }}">
            Responder
          </a>
        @endif
      </div>
    </main>
  </div>
</x-app-layout>
