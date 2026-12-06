@'
<main class="flex min-h-screen items-center justify-center px-4 pt-24 pb-16 sm:px-6">
  <div class="max-w-md text-center">
    <p class="text-6xl font-extrabold text-brand-600 dark:text-brand-400">{{ $code }}</p>
    <h1 class="mt-4 text-2xl font-bold tracking-tight">{{ $heading }}</h1>
    <p class="mt-3 text-gray-600 dark:text-gray-400">{{ $text }}</p>
    <a href="{{ route('home') }}"
      class="mt-8 inline-block rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-950">
      Kembali ke beranda
    </a>
  </div>
</main>
