<!-- Hero: dibuat tinggi supaya ada ruang scroll; isinya menempel (sticky) di layar -->
<section id="home" data-nav="home" data-theme="dark" data-hero class="relative h-[230vh]">
  <div class="sticky top-0 h-screen overflow-hidden bg-ink">

    <!-- Latar buram dari foto yang sama, mengisi sisi kiri-kanan -->
    <img src="{{ asset('images/bg.png') }}" alt="" aria-hidden="true"
      class="absolute inset-0 z-0 h-full w-full scale-125 object-cover opacity-50 blur-2xl">

    <!-- LAYER 1: foto background (tanpa orang) -->
    <div class="absolute inset-0 z-[1] flex items-center justify-center">
      <img data-hero-photo src="{{ asset('images/bg.png') }}" alt=""
        class="h-full w-full object-cover object-[40%_50%] will-change-transform md:w-auto md:max-w-none md:object-contain md:[mask-image:linear-gradient(to_right,transparent,#000_22%,#000_78%,transparent)]">
    </div>

<!-- LAYER 2: judul (di belakang orang) -->
<div data-hero-title style="z-index:10; padding-bottom:47vh;"
     class="absolute inset-0 flex items-center justify-center px-4 text-center opacity-0">
  <h1 style="letter-spacing:0.08em; line-height:1.05;"
      class="text-5xl font-black text-white uppercase drop-shadow-[0_6px_30px_rgba(0,0,0,0.6)] sm:text-7xl lg:text-8xl">
    Welcome to<br>my portofolio
  </h1>
</div>

<!-- LAYER 3: orang (di depan judul) -->
<div data-hero-photo style="z-index:20"
     class="pointer-events-none absolute inset-0 will-change-transform">
  <div class="absolute inset-x-0 flex justify-center" style="bottom:15%; height:58%;">
    <img src="{{ asset('images/hero-person.png') }}" alt="Satrio di jalur pendakian Gunung Seminung"
         style="height:100%; width:auto; max-width:none;">
  </div>
</div>

<!-- "Pepohonan": bingkai gelap di tepi yang memudar saat di-scroll -->
    <div data-hero-trees class="pointer-events-none absolute inset-0 z-30 bg-[radial-gradient(ellipse_at_center,transparent_28%,rgba(2,10,5,0.94)_82%)]"></div>

    <!-- Sapaan awal -->
    <div data-hero-intro class="absolute inset-x-0 bottom-14 z-40 px-6 text-center sm:bottom-16">
      <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-300">Halo, saya</p>
      <p class="mt-2 text-2xl font-extrabold sm:text-4xl">Satrio Dwi Saipul Bagus</p>
      <p class="mt-1 text-base text-gray-300 sm:text-lg">
        Saya seorang <span id="role-text" class="inline-block font-semibold text-white transition-opacity duration-300">Web Developer</span>
      </p>
      <p class="mt-6 text-xs tracking-widest text-gray-400 uppercase">Scroll ke bawah</p>
    </div>

    <!-- Peralihan halus ke bagian About -->
    <div data-hero-fade class="pointer-events-none absolute inset-x-0 bottom-0 z-50 h-1/2 bg-linear-to-b from-transparent to-ink opacity-0"></div>
  </div>
</section>

