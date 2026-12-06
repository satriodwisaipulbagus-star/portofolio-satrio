@php $cv = config('portfolio.cv_file'); @endphp

<section id="about" data-nav="about" data-theme="dark"
  style="padding-top:70vh;"
  class="contour-dark relative overflow-hidden bg-ink px-4 pb-20 sm:px-6">

  <!-- Jeda kosong: menutup kontur, lalu memudar (bayangan) menuju About Me -->
  <div aria-hidden="true"
    style="position:absolute; top:0; left:0; right:0; height:95vh; pointer-events:none; z-index:0;
           background:linear-gradient(to bottom, #050510 0%, #050510 43%, rgba(5,5,16,0) 100%);"></div>

  <div class="mx-auto max-w-6xl" style="position:relative; z-index:1;">

    <h2 style="margin-bottom:11rem;"
        class="reveal text-center text-5xl font-black tracking-tight sm:text-6xl lg:text-7xl">About Me</h2>
          <div class="grid items-end gap-10 lg:grid-cols-[1fr_auto_1fr] lg:gap-14">

      <!-- Kiri: sapaan + nama -->
      <div class="reveal order-2 text-center lg:order-1 lg:text-left">
        <p class="text-5xl font-extrabold tracking-tight text-brand-500 sm:text-6xl xl:text-7xl">Hi, I'm</p>
        <h2 class="mt-1 text-4xl leading-tight font-extrabold tracking-tight sm:text-5xl xl:text-6xl">Satrio Dwi Saipul Bagus</h2>
        @if (filled($cv))
          <a href="{{ asset($cv) }}" target="_blank" rel="noopener noreferrer"
            class="mt-8 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 font-bold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-500">
            View CV
          </a>
        @endif
      </div>

<!-- Tengah: foto dengan efek kursor -->
<div class="reveal order-1 flex justify-center lg:order-2">

  <style>
    /* Di dalam lingkaran kursor, foto dasar dihapus supaya foto kedua benar-benar menggantikannya */
    [data-photo-reveal].is-hover [data-photo-base] {
      -webkit-mask-image: radial-gradient(circle 95px at var(--mx, -300px) var(--my, -300px), transparent 55%, #000 100%);
      mask-image: radial-gradient(circle 95px at var(--mx, -300px) var(--my, -300px), transparent 55%, #000 100%);
    }
  </style>

<div data-photo-reveal class="relative cursor-none"
     style="width:min(30rem, 80vw); aspect-ratio:4/5;
            transform:translate(0rem, 0rem);
            filter:drop-shadow(0 0 40px rgba(0,0,0,0.9));
            -webkit-mask-image:linear-gradient(to bottom,#000 72%,transparent 100%);
            mask-image:linear-gradient(to bottom,#000 72%,transparent 100%);">
<img data-photo-base src="{{ asset('images/profile.png') }}" alt="Foto Satrio Dwi Saipul Bagus"
     class="absolute inset-0 h-full w-full"
     style="object-fit:contain; object-position:bottom; transform:translateY(-6%);">
<img data-reveal-layer src="{{ asset('images/profilee2.png') }}" alt="" aria-hidden="true"
     class="reveal-layer absolute inset-0 h-full w-full"
     style="object-fit:contain; object-position:bottom; transform:translate(-3.5%, -1%);">
<span data-reveal-dot class="pointer-events-none absolute top-0 left-0 hidden h-3 w-3 rounded-full bg-white shadow lg:block"
          style="transform: translate(var(--mx,-300px), var(--my,-300px)) translate(-50%,-50%)"></span>
  </div>
</div>

      <!-- Kanan: paragraf + tombol -->
      <div class="reveal order-3 text-center lg:text-left">
        <p class="leading-relaxed text-gray-300 sm:text-lg">
          Mahasiswa Teknik Informatika di
          <span class="font-semibold text-white">Universitas Teknokrat Indonesia</span>
          yang tertarik pada Web Development dan Data Analysis. Saya senang membangun
          tampilan web yang rapi, responsif, dan mudah digunakan.
        </p>
        <a href="#portfolio"
          class="mt-8 inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 font-bold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-500">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
          View Projects
        </a>
      </div>
    </div>

    <!-- Education & Experience -->
    <div class="mt-24 grid gap-14 lg:grid-cols-2 lg:gap-20">
      @foreach ([['Education', $education], ['Experience', $experience]] as [$heading, $items])
        <div>
          <h3 class="mb-8 text-2xl font-extrabold">{{ $heading }}</h3>
          <ol class="relative space-y-8">
            <span class="absolute top-5 bottom-5 left-5 w-px bg-white/15" aria-hidden="true"></span>
            @foreach ($items as $item)
              <li class="tl-item relative flex gap-4 sm:gap-5">
                <span class="tl-num relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-800 text-sm font-bold transition">{{ $loop->iteration }}</span>
                <div class="min-w-0 flex-1">
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-lg font-bold">{{ $item['org'] }}</p>
                    @if (filled($item['period'] ?? null))
                      <span class="rounded-full border border-white/15 px-3 py-1 text-xs text-gray-300">{{ $item['period'] }}</span>
                    @endif
                  </div>
                  <p class="mt-1 text-xl font-extrabold">{{ $item['title'] }}</p>
                  <p class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-400">
                    {{ $item['meta'] }}
                    <span class="rounded-md border border-white/15 px-2 py-0.5 text-xs text-gray-200">{{ $item['tag'] }}</span>
                  </p>
                </div>
              </li>
            @endforeach
          </ol>
        </div>
      @endforeach
    </div>
  </div>
</section>
