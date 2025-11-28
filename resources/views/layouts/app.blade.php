<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ $title ?? 'Inventory' }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- or your assets --}}
  @livewireStyles
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">
  <nav class="bg-white shadow">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
      <div class="text-lg font-semibold">Inventory System</div>
      <div>
        <a href="{{ route('products.index') }}" class="mr-4">Products</a>
        <a href="{{ route('reports.print') }}" target="_blank">Print report</a>
      </div>
    </div>
  </nav>

  <main class="container mx-auto px-4 py-6">
    @if(session('status'))
      <div class="p-3 bg-green-100 border-l-4 border-green-500 mb-4">{{ session('status') }}</div>
    @endif

    {{ $slot ?? $content }}
  </main>

  @livewireScripts
</body>
</html>
