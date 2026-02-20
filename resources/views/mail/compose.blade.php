{{-- resources/views/mail/compose.blade.php --}}
<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Redactar</h2>
  </x-slot>

  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-gray-100 rounded-xl">
      <div class="flex">
        @include('mail.partials.sidebar')

        <main class="flex-1 p-6">
          <form method="POST"
                action="{{ route('mail.store') }}"
                enctype="multipart/form-data"
                class="bg-white p-6 rounded-xl shadow-sm border space-y-4">
            @csrf

            {{-- Meta datos --}}
            <div class="grid sm:grid-cols-3 gap-4">
              <div>
                <label class="block font-semibold mb-1">Folio</label>
                <input type="text" name="folio" value="{{ old('folio') }}"
                       class="w-full border rounded-lg p-2" placeholder="Ej: CD-2025-001">
                @error('folio') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              </div>

              <div>
                <label class="block font-semibold mb-1">Solicitante</label>
                <input type="text" name="solicitante" value="{{ old('solicitante') }}"
                       class="w-full border rounded-lg p-2" placeholder="Nombre del solicitante">
                @error('solicitante') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              </div>

              <div>
                <label class="block font-semibold mb-1">Número de oficio</label>
                <input type="text" name="oficio_number" value="{{ old('oficio_number') }}"
                       class="w-full border rounded-lg p-2" placeholder="Ej: OF-123/2025">
                @error('oficio_number') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              </div>
            </div>

            {{-- Para / Asunto / Mensaje --}}
            <div>
              <label class="block font-semibold mb-1">Para (email registrado)</label>
              <input type="email" name="to" value="{{ old('to', request('to')) }}"
                     class="w-full border rounded-lg p-2" required>
              @error('to') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
              <label class="block font-semibold mb-1">Asunto</label>
              <input type="text" name="subject" value="{{ old('subject', request('subject')) }}"
                     class="w-full border rounded-lg p-2" required>
              @error('subject') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
              <label class="block font-semibold mb-1">Mensaje</label>
              <textarea name="body" rows="8" class="w-full border rounded-lg p-2" required>{{ old('body') }}</textarea>
              @error('body') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Adjuntos --}}
            <div>
              <label class="block font-semibold mb-1">Adjuntos</label>
              <input type="file" name="attachments[]" multiple
                     class="w-full border rounded-lg p-2"
                     accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png,.webp,.zip,.rar,.7z">
              <p class="text-xs text-gray-500 mt-1">Máx. 5 archivos, 10 MB c/u.</p>
              @error('attachments') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
              @error('attachments.*') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Acciones --}}
            <div class="flex gap-2">
              {{-- Enviar (POST a mail.store) --}}
              <button type="submit" class="btn-guindo" formaction="{{ route('mail.store') }}">
                Enviar
              </button>

              {{-- Guardar borrador (POST a drafts.store) --}}
              <button type="submit" class="btn-primary" formaction="{{ route('drafts.store') }}">
                Guardar borrador
              </button>

              {{-- Cancelar → bandeja --}}
              <a href="{{ route('mail.index', ['folder' => 'inbox']) }}" class="btn-primary">
                Cancelar
              </a>
            </div>
          </form>
        </main>
      </div>
    </div>
  </div>
</x-app-layout>
