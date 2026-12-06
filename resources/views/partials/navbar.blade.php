@php
  $links = [['Home', 'home'], ['About', 'about'], ['Portfolio', 'portfolio'], ['Contact', 'contact']];
@endphp

<header class="fixed inset-x-0 top-6 z-50 flex justify-center px-3 sm:top-7">
  <nav id="site-nav" class="nav-pill relative rounded-full p-1.5" aria-label="Navigasi utama">

    <!-- Maskot kecil yang berpindah mengikuti menu aktif -->
    <span id="nav-mascot" class="pointer-events-none absolute -top-6 left-0 z-10 transition-transform duration-500 ease-out" aria-hidden="true">
      <!-- Maskot Black Panther: oval ungu gelap (warna Wakanda) dengan kepala panther hitam bermata putih -->
      <span class="relative block h-9 w-12 -translate-x-1/2 overflow-hidden rounded-[50%] shadow-lg ring-2 ring-slate-300/90"
        style="background: radial-gradient(circle at 50% 35%, #5b21b6 0%, #2e1065 55%, #170a33 100%);">
        <svg viewBox="0 0 100 60" class="absolute inset-0 h-full w-full p-0.5" aria-hidden="true">
          <!-- kepala + telinga -->
          <path fill="#050507" stroke="#cbd5e1" stroke-width="1.6" stroke-linejoin="round"
            d="M22 3 L38 16 Q50 12 62 16 L78 3 L86 26 Q88 39 73 49 Q62 57 50 58 Q38 57 27 49 Q12 39 14 26 Z"/>
          <!-- garis perak di dahi & pipi (corak kostum) -->
          <path fill="none" stroke="#94a3b8" stroke-width="1.4" stroke-linecap="round"
            d="M50 17 L50 25 M42 19 L44 25 M58 19 L56 25 M22 34 L31 38 M78 34 L69 38"/>
          <!-- mata putih menyipit (berkedip) -->
          <path class="mascot-eye" style="transform-box: fill-box;" fill="#fff" d="M27 29 L45 32 L41 38 Q33 38 27 29 Z"/>
          <path class="mascot-eye" style="transform-box: fill-box;" fill="#fff" d="M73 29 L55 32 L59 38 Q67 38 73 29 Z"/>
          <!-- hidung & mulut -->
          <path fill="#94a3b8" d="M45 43 L55 43 L50 49 Z"/>
          <path fill="none" stroke="#94a3b8" stroke-width="1.3" stroke-linecap="round" d="M50 49 L50 52 M42 54 Q50 51 58 54"/>
        </svg>
      </span>
      <span class="absolute top-7 left-0 h-3 w-3 -translate-x-1/2 rotate-45" style="background:#2e1065;"></span>
    </span>

    <ul class="relative flex items-center gap-0.5 sm:gap-2">
      @foreach ($links as [$label, $id])
        <li>
          <a href="{{ route('home') }}#{{ $id }}" data-nav-link="{{ $id }}"
            class="nav-link block rounded-full px-3.5 py-2 text-sm font-bold sm:px-6 sm:py-2.5 sm:text-base">
            {{ $label }}
          </a>
        </li>
      @endforeach
    </ul>
  </nav>
</header>