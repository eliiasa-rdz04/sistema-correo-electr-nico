<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body class="font-sans text-gray-900 antialiased bg-[#98989A]">
    {{-- Contenedor centrado --}}
    <div class="relative min-h-screen flex items-center justify-center">

      {{-- Título fijo arriba (más pequeño) --}}
      <div class="absolute top-3 left-1/2 -translate-x-1/2 z-10">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight uppercase text-[#13322e]">
          comunicacion procesal y administrativa
        </h1>
      </div>

      {{-- Tarjeta del formulario (centrada, sin desplazamiento) --}}
      <div class="w-full sm:max-w-md px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        {{ $slot }}
      </div>
    </div>
  </body>
</html>
