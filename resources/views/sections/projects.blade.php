@php
  $tabs = [
    'projects' => ['Projects', 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
    'certificates' => ['Certificates', 'M12 15a6 6 0 100-12 6 6 0 000 12zm-3 4.5L12 17l3 2.5V14.5a8 8 0 01-6 0v5z'],
    'awards' => ['Awards', 'M8 21h8m-4-4v4m-5-18h10v5a5 5 0 01-10 0V3zm10 2h3v2a3 3 0 01-3 3M7 5H4v2a3 3 0 003 3'],
  ];
@endphp

<section id="portfolio-content" data-nav="portfolio" data-theme="light" class="contour-light bg-gray-50 px-4 pt-32 pb-20 text-gray-900 sm:px-6">
  <div class="mx-auto max-w-6xl">

    <h2 class="reveal text-center text-5xl font-black tracking-tight text-gray-950 sm:text-6xl">Portofolio</h2>

    <!-- Tab -->
    <div class="reveal mx-auto mt-8 grid max-w-3xl grid-cols-3 gap-2 rounded-2xl bg-white p-2 shadow-lg shadow-slate-900/5" role="tablist">
      @foreach ($tabs as $key => [$label, $icon])
        <button type="button" role="tab" data-tab="{{ $key }}"
          class="tab-btn flex flex-col items-center gap-1.5 rounded-xl px-2 py-4 text-sm font-bold sm:text-base {{ $loop->first ? 'is-active' : '' }}">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" /></svg>
          {{ $label }}
        </button>
      @endforeach
    </div>

    <!-- Panel Projects: carousel -->
    <div data-panel="projects" class="mt-12">
      @if ($featuredProjects->isEmpty())
        <p class="text-center text-gray-600">Belum ada proyek unggulan yang ditampilkan.</p>
      @else
        <div class="relative">
          <div data-carousel class="flex snap-x snap-mandatory gap-6 overflow-x-auto px-1 pt-1 pb-8 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach ($featuredProjects as $project)
              <div class="w-[85%] shrink-0 snap-start sm:w-[26rem]">
                @include('partials.project-card', ['project' => $project, 'number' => $loop->iteration, 'tag' => 'h3'])
              </div>
            @endforeach
          </div>
          <button type="button" data-carousel-prev aria-label="Sebelumnya"
            class="absolute top-1/2 -left-2 hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-brand-600 text-white shadow-lg transition hover:bg-brand-700 md:flex">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
          </button>
          <button type="button" data-carousel-next aria-label="Berikutnya"
            class="absolute top-1/2 -right-2 hidden h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-brand-600 text-white shadow-lg transition hover:bg-brand-700 md:flex">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
          </button>
        </div>
        <div class="mt-4 text-center">
          <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 font-bold text-brand-600 hover:underline">Lihat Semua Proyek &rarr;</a>
        </div>
      @endif
    </div>

    <!-- Panel Certificates & Awards -->
    @foreach (['certificates' => [$certificates, 'Belum ada sertifikat yang ditampilkan.'], 'awards' => [$awards, 'Belum ada penghargaan yang ditampilkan.']] as $key => [$items, $empty])
      <div data-panel="{{ $key }}" class="mt-12 hidden">
        @if ($items->isEmpty())
          <p class="text-center text-gray-600">{{ $empty }}</p>
        @else
          <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
              <article class="rounded-3xl bg-white p-3 shadow-[0_12px_40px_-14px_rgba(15,23,42,0.25)]">
                @if ($item->image_url)
                  <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-44 w-full rounded-2xl object-cover" loading="lazy" onerror="this.remove()">
                @endif
                <div class="px-2 py-4">
                  <h3 class="text-lg font-extrabold">{{ $item->title }}</h3>
                  <p class="mt-1 text-sm text-gray-600">{{ $item->issuer }}{{ filled($item->year) ? (filled($item->issuer) ? ' · ' : '') . $item->year : '' }}</p>
                </div>
              </article>
            @endforeach
          </div>
        @endif
      </div>
    @endforeach
  </div>
</section>
