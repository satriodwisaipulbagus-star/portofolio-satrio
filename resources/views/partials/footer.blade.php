<footer class="border-t border-gray-200 bg-gray-100 px-4 py-10 sm:px-6 dark:border-gray-800 dark:bg-gray-900">
  <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 md:flex-row">

    <a href="{{ route('home') }}#home" class="text-lg font-bold tracking-tight">
      Portfolio <span class="text-brand-600 dark:text-brand-400">Satrio</span>
    </a>

    <ul class="flex flex-wrap justify-center gap-6 text-sm text-gray-600 dark:text-gray-400">
      <li><a href="{{ route('home') }}#about" class="transition hover:text-brand-600 dark:hover:text-brand-400">About</a></li>
      <li><a href="{{ route('home') }}#skills" class="transition hover:text-brand-600 dark:hover:text-brand-400">Skills</a></li>
      <li><a href="{{ route('projects') }}" class="transition hover:text-brand-600 dark:hover:text-brand-400">Projects</a></li>
      <li><a href="{{ route('home') }}#contact" class="transition hover:text-brand-600 dark:hover:text-brand-400">Contact</a></li>
    </ul>

    <p class="text-sm text-gray-500 dark:text-gray-400">
      &copy; <span id="year">{{ date('Y') }}</span> Satrio Dwi Saipul Bagus
    </p>
  </div>
</footer>