@php
  // Efek terbang menembus foto: posisi & gerakan diatur di resources/js/app.js (MEM_SLOTS, MEM_SPREAD, MEM_B, ...).
  $N = count($memories);
  $step = 24;                                   // jarak scroll (vh) per foto; makin kecil = makin cepat
  $span = max(60, (int) round(($N + 4.8) * $step));   // dihitung ulang oleh JS; ini cadangan
@endphp

@if ($N > 0)
<style>
  #memories { --span: {{ $span }}; height: calc(100vh + var(--span) * 1vh); }
  #memories .mem { left: 50%; top: 50%; width: clamp(165px, 19vw, 350px); will-change: transform, opacity, translate, scale; }
  @media (max-width: 767px) {
    #memories .mem { width: 50vw; }
  }
</style>

<section id="memories" data-nav="portfolio" data-theme="light" data-memories data-span="{{ $span }}" data-step="{{ $step }}"
  class="relative text-gray-900">
  <div class="contour-light bg-gray-50" style="position:sticky; top:0; height:100vh; overflow:hidden;">

    <div data-memories-title class="pointer-events-none text-center" style="position:absolute; top:6.5rem; left:0; right:0; z-index:100;">
      <p class="text-sm font-bold tracking-widest text-brand-600 uppercase">Kenangan</p>
      <h2 class="mt-1 text-3xl font-black tracking-tight sm:text-4xl">Memories</h2>
    </div>

    @foreach ($memories as $j => $memory)
      <figure data-memory data-index="{{ $j }}" data-seed="{{ $j }}" data-depth="{{ [3, 2, 1][$j % 3] }}"
        class="mem overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20"
        style="position:absolute; translate:-50% -50%; aspect-ratio:3/4; margin:0; opacity:0; visibility:hidden;">
        <span class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90" aria-hidden="true">{{ $memory->caption }}</span>
        @if ($memory->image_url)
          <img src="{{ $memory->image_url }}" alt="{{ $memory->caption }}" loading="lazy" decoding="async" draggable="false"
            style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;" onerror="this.remove()">
        @endif
      </figure>
    @endforeach

  </div>
</section>
@endif