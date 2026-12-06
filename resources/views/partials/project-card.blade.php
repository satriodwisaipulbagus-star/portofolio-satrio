@php
  $tag = $tag ?? 'h3';
  $number = $number ?? 1;
  $gradients = ['from-brand-500 to-brand-900', 'from-brand-600 to-gray-900', 'from-brand-400 to-brand-800'];
  $gradient = $gradients[($number - 1) % count($gradients)];
@endphp

<article id="project-{{ $project->id }}" class="group flex h-full flex-col rounded-3xl bg-white p-3 text-gray-900 shadow-[0_12px_40px_-14px_rgba(15,23,42,0.25)] transition hover:-translate-y-1">

  <div class="relative flex h-48 items-center justify-center overflow-hidden rounded-2xl bg-linear-to-br {{ $gradient }} text-5xl font-extrabold text-white/90">
    <span aria-hidden="true">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
    @if ($project->image_url)
      <img src="{{ $project->image_url }}" alt="Tampilan {{ $project->title }}"
        class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105"
        loading="lazy" onerror="this.remove()">
    @endif
  </div>

  <div class="flex flex-1 flex-col px-2 pt-5 pb-2">
    <{{ $tag }} class="text-xl font-extrabold">{{ $project->title }}</{{ $tag }}>
    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $project->description }}</p>

    <div class="mt-4 flex flex-wrap gap-2">
      @foreach ($project->tech ?? [] as $tech)
        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">{{ $tech }}</span>
      @endforeach
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm font-semibold">
      <a href="{{ route('projects') }}#project-{{ $project->id }}"
        class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 font-bold text-white transition hover:bg-brand-700">
        Details
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
      </a>
      @if (filled($project->demo_url))
        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="text-brand-600 hover:underline">Demo</a>
      @endif
      @if (filled($project->github_url))
        <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="text-gray-600 hover:underline">GitHub</a>
      @endif
    </div>
  </div>
</article>
