@if (session('status'))
  <div class="mx-auto mb-6 max-w-6xl rounded-lg bg-brand-100 px-4 py-3 text-sm font-medium text-brand-800 dark:bg-brand-900/40 dark:text-brand-300" role="status">
    {{ session('status') }}
  </div>
@endif