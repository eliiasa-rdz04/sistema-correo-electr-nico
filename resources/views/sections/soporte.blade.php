<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl uppercase text-pjGreen">Soporte técnico</h2>
  </x-slot>

  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-gray-100 rounded-xl">
      <div class="flex">
        @include('mail.partials.sidebar')

        <main class="flex-1 p-6 space-y-4">
          <div class="bg-white border rounded-xl p-6">
            <h3 class="font-semibold text-pjGreen mb-2">Panel de Soporte</h3>
            <p class="text-gray-700">soporte.</p>
          </div>
        </main>
      </div>
    </div>
  </div>
</x-app-layout>
