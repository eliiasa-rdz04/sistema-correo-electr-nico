<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Editar borrador</h2></x-slot>
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-gray-100 rounded-xl">
      <div class="flex">
        @include('mail.partials.sidebar')

        <main class="flex-1 p-6">
          @if(session('ok'))
            <div class="mb-4 badge bg-guindo">{{ session('ok') }}</div>
          @endif

          <form method="POST" action="{{ route('drafts.update', $draft) }}" enctype="multipart/form-data"
                class="bg-white p-6 rounded-xl shadow-sm border space-y-4">
            @csrf @method('PUT')

            <div class="grid sm:grid-cols-3 gap-4">
              <div>
                <label class="block font-semibold mb-1">Folio</label>
                <input type="text" name="folio" value="{{ old('folio', $draft->folio) }}" class="w-full border rounded-lg p-2">
                @error('folio') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              </div>
              <div>
                <label class="block font-semibold mb-1">Solicitante</label>
                <input type="text" name="solicitante" value="{{ old('solicitante', $draft->solicitante) }}" class="w-full border rounded-lg p-2">
                @error('solicitante') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              </div>
              <div>
                <label class="block font-semibold mb-1">Número de oficio</label>
                <input type="text" name="oficio_number" value="{{ old('oficio_number', $draft->oficio_number) }}" class="w-full border rounded-lg p-2">
                @error('oficio_number') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              </div>
            </div>

            <div>
              <label class="block font-semibold mb-1">Para (email registrado)</label>
              <input type="email" name="to" value="{{ old('to', $draft->to_email) }}" class="w-full border rounded-lg p-2">
              @error('to') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
              <label class="block font-semibold mb-1">Asunto</label>
              <input type="text" name="subject" value="{{ old('subject', $draft->subject) }}" class="w-full border rounded-lg p-2">
              @error('subject') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
              <label class="block font-semibold mb-1">Mensaje</label>
              <textarea name="body" rows="8" class="w-full border rounded-lg p-2">{{ old('body', $draft->body) }}</textarea>
              @error('body') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
              <label class="block font-semibold mb-1">Adjuntar más archivos</label>
              <input type="file" name="attachments[]" multiple class="w-full border rounded-lg p-2"
                     accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png,.webp,.zip,.rar,.7z">
              <p class="text-xs text-gray-500 mt-1">Máx. 5 archivos, 10 MB c/u.</p>
              @error('attachments') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              @error('attachments.*') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            @if($draft->attachments->count())
              <div class="bg-gray-50 border rounded-xl p-4">
                <div class="font-semibold mb-2">Adjuntos actuales</div>
                <ul class="space-y-2">
                  @foreach($draft->attachments as $a)
                    <li class="flex items-center justify-between">
                      <div>
                        <div class="font-medium">{{ $a->original_name }}</div>
                        <div class="text-xs text-gray-500">{{ number_format($a->size / 1024, 1) }} KB @if($a->mime) • {{ $a->mime }} @endif</div>
                      </div>
                      <a class="btn-primary" href="{{ route('drafts.attachment.download', [$draft, $a]) }}">Descargar</a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif

            <div class="flex gap-2">
              <button class="btn-primary">Guardar cambios</button>
              <form method="POST" action="{{ route('drafts.send', $draft) }}">
                @csrf
                <button class="btn-guindo">Enviar</button>
              </form>
              <a href="{{ route('drafts.index') }}" class="btn-primary">Volver</a>
            </div>
          </form>
        </main>
      </div>
    </div>
  </div>
</x-app-layout>
