@php
  // Ikon per kategori. Kategori baru dari admin memakai ikon cadangan.
  $icons = [
    'Frontend' => ['M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
    'Backend & Database' => ['M4 7v10c0 2 3.6 3 8 3s8-1 8-3V7M4 7c0 2 3.6 3 8 3s8-1 8-3M4 7c0-2 3.6-3 8-3s8 1 8 3M4 12c0 2 3.6 3 8 3s8-1 8-3'],
    'Tools' => [
      'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
      'M15 12a3 3 0 11-6 0 3 3 0 016 0z',
    ],
  ];
  $defaultIcon = ['M13 10V3L4 14h7v7l9-11h-6z'];
@endphp

<section id="skills" data-nav="about" data-theme="dark" class="contour-dark bg-ink px-4 py-20 sm:px-6">
  <div class="mx-auto max-w-6xl">

    <div class="reveal mb-12">
      <p class="text-sm font-semibold uppercase tracking-widest text-brand-600 dark:text-brand-400">Kemampuan</p>
      <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Skills</h2>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
      @forelse ($skillGroups as $category => $skills)
        <div class="reveal rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
          <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                @foreach ($icons[$category] ?? $defaultIcon as $path)
                  <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                @endforeach
              </svg>
            </span>
            <h3 class="text-lg font-bold">{{ $category }}</h3>
          </div>

          <ul class="mt-6 space-y-4">
            @foreach ($skills as $skill)
              <li>
                <div class="mb-1 flex justify-between text-sm font-medium">
                  <span>{{ $skill->name }}</span>
                  <span class="text-gray-500 dark:text-gray-400">{{ $skill->level }}%</span>
                </div>
                <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-800">
                  <div class="skill-bar h-2 rounded-full bg-brand-500" data-level="{{ $skill->level }}"></div>
                </div>
              </li>
            @endforeach
          </ul>
        </div>
      @empty
        <p class="text-gray-600 dark:text-gray-400">Belum ada skill yang ditampilkan.</p>
      @endforelse
    </div>

  </div>
</section>