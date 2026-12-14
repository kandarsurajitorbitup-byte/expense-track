<!DOCTYPE html>
<html land="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>
    @yield('title', config('app.name'))
  </title>

  @vite([
    'resources/css/app.css',
    'resources/js/app.js'
  ])

  @livewireStyles

</head>

<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">

  <header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-6">
      <a href="{{ route('dashboard') }}" class="text-xl font-bold text-brand-600">
        ExpenseTrack
      </a>
      <nav class="text-sm font-medium text-slate-600">
        <a href="{{ route('dashboard') }}" class="hover:text-brand-600">
          Dashboard</a>
        <a href="{{ route('about') }}" class="hover:text-brand-600">
          About</a>
      </nav>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-8">
    @yield('content')
  </main>

  <footer class="border-t border-slate-200 py-6 text-center text-sm text-slate-500">
    &copy; {{ now()->year }} ExpenseTrack
  </footer>

  @livewireScripts

</body>

</html>