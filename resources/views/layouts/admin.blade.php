<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Dashboard') | Admin Portfolio Satrio</title>

  <!-- Terapkan tema tersimpan sebelum halaman digambar -->
  <script>
    try {
      const saved = localStorage.getItem("theme");
      const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
      if (saved === "dark" || (!saved && prefersDark)) {
        document.documentElement.classList.add("dark");
      }
    } catch (e) {}
  </script>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900 transition-colors duration-300 dark:bg-gray-950 dark:text-gray-100">

  <!-- ===== Sidebar (layar lebar) ===== -->
  <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-gray-200 bg-white md:flex dark:border-gray-800 dark:bg-gray-900">
    <div class="flex h-16 items-center border-b border-gray-200 px-6 dark:border-gray-800">
      <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold tracking-tight">
        Portfolio <span class="text-brand-600 dark:text-brand-400">Admin</span>
      </a>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto p-4" aria-label="Menu admin">
      @include('admin.partials.nav', ['mobile' => false])
    </nav>

    <div class="space-y-3 border-t border-gray-200 p-4 dark:border-gray-800">
      <div class="px-3 text-sm">
        <p class="truncate font-semibold">{{ auth()->user()->name }}</p>
        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
      </div>

      <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
        Lihat website
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
      </a>

      <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit"
          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-800 transition hover:border-red-500 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-brand-400 dark:border-gray-700 dark:text-gray-200 dark:hover:border-red-400 dark:hover:text-red-400">
          Logout
        </button>
      </form>
    </div>
  </aside>

  <!-- ===== Area konten ===== -->
  <div class="min-w-0 md:pl-64">

    <!-- Bar atas + menu mobile -->
    <div class="sticky top-0 z-30 border-b border-gray-200 bg-white/80 backdrop-blur dark:border-gray-800 dark:bg-gray-950/80">
      <div class="flex h-16 items-center justify-between px-4 sm:px-6">

        <div class="flex items-center gap-2">
          <button id="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu"
            class="rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-brand-400 md:hidden dark:text-gray-300 dark:hover:bg-gray-800">
            <svg id="icon-open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="icon-close" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
          <h1 class="text-lg font-bold tracking-tight">@yield('heading', 'Dashboard')</h1>
        </div>

        <button id="theme-toggle" type="button" aria-label="Ganti mode tampilan"
          class="rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-brand-400 dark:text-gray-300 dark:hover:bg-gray-800">
          <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
          </svg>
          <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
        </button>
      </div>

      <!-- Menu mobile -->
      <div id="mobile-menu" class="hidden border-t border-gray-200 md:hidden dark:border-gray-800">
        <nav class="space-y-1 p-4" aria-label="Menu admin">
          @include('admin.partials.nav', ['mobile' => true])

          <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
            class="mobile-link flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
            Lihat website
          </a>

          <form method="POST" action="{{ route('admin.logout') }}" class="pt-2">
            @csrf
            <button type="submit"
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-800 transition hover:border-red-500 hover:text-red-600 dark:border-gray-700 dark:text-gray-200 dark:hover:border-red-400 dark:hover:text-red-400">
              Logout ({{ auth()->user()->name }})
            </button>
          </form>
        </nav>
      </div>
    </div>

    <main class="p-4 sm:p-6 lg:p-8">
      @include('admin.partials.flash')
      @yield('content')
    </main>
  </div>

</body>
</html>