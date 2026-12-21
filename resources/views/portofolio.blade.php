<!doctype html>
<html lang="id" class="dark scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio Satrio</title>
    <meta
      name="description"
      content="Portofolio Satrio Dwi Saipul Bagus, mahasiswa Teknik Informatika di bidang Web Development dan Data Analysis."
    />
    <meta name="theme-color" content="#050510" />

    <!-- Tailwind CSS v4: hasil kompilasi resources/css/portfolio.css -->
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
  </head>

  <body class="overflow-x-hidden bg-ink text-gray-100">
    <header
      class="fixed inset-x-0 top-6 z-50 flex justify-center px-3 sm:top-7"
    >
      <nav
        id="site-nav"
        class="nav-pill relative flex w-full items-center justify-between rounded-full p-1.5 pr-1.5 pl-2 md:w-auto md:gap-3"
        aria-label="Navigasi utama"
      >
        <a
          href="#home"
          class="nav-brand inline-flex shrink-0 items-center gap-2 rounded-full px-2 py-1.5 text-sm font-extrabold text-white sm:text-base"
        >
          <span
            class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-sm text-white"
            aria-hidden="true"
            >S</span
          >
          <span>Satrio</span>
        </a>

        <!-- Maskot kecil yang berpindah mengikuti menu aktif -->
        <span
          id="nav-mascot"
          class="pointer-events-none absolute -top-6 left-0 z-10 hidden transition-transform duration-500 ease-out md:block"
          aria-hidden="true"
        >
          <!-- Maskot Black Panther: oval ungu gelap (warna Wakanda) dengan kepala panther hitam bermata putih -->
          <span
            class="relative block h-9 w-12 -translate-x-1/2 overflow-hidden rounded-[50%] shadow-lg ring-2 ring-slate-300/90"
            style="
              background: radial-gradient(
                circle at 50% 35%,
                #5b21b6 0%,
                #2e1065 55%,
                #170a33 100%
              );
            "
          >
            <svg
              viewBox="0 0 100 60"
              class="absolute inset-0 h-full w-full p-0.5"
              aria-hidden="true"
            >
              <!-- kepala + telinga -->
              <path
                fill="#050507"
                stroke="#cbd5e1"
                stroke-width="1.6"
                stroke-linejoin="round"
                d="M22 3 L38 16 Q50 12 62 16 L78 3 L86 26 Q88 39 73 49 Q62 57 50 58 Q38 57 27 49 Q12 39 14 26 Z"
              />
              <!-- garis perak di dahi & pipi (corak kostum) -->
              <path
                fill="none"
                stroke="#94a3b8"
                stroke-width="1.4"
                stroke-linecap="round"
                d="M50 17 L50 25 M42 19 L44 25 M58 19 L56 25 M22 34 L31 38 M78 34 L69 38"
              />
              <!-- mata putih menyipit (berkedip) -->
              <path
                class="mascot-eye"
                style="transform-box: fill-box"
                fill="#fff"
                d="M27 29 L45 32 L41 38 Q33 38 27 29 Z"
              />
              <path
                class="mascot-eye"
                style="transform-box: fill-box"
                fill="#fff"
                d="M73 29 L55 32 L59 38 Q67 38 73 29 Z"
              />
              <!-- hidung & mulut -->
              <path fill="#94a3b8" d="M45 43 L55 43 L50 49 Z" />
              <path
                fill="none"
                stroke="#94a3b8"
                stroke-width="1.3"
                stroke-linecap="round"
                d="M50 49 L50 52 M42 54 Q50 51 58 54"
              />
            </svg>
          </span>
          <span
            class="absolute top-7 left-0 h-3 w-3 -translate-x-1/2 rotate-45"
            style="background: #2e1065"
          ></span>
        </span>

        <ul
          class="relative ml-auto hidden items-center gap-0.5 sm:gap-2 md:flex"
        >
          <li>
            <a
              href="#home"
              data-nav-link="home"
              class="nav-link block rounded-full px-3.5 py-2 text-sm font-bold sm:px-6 sm:py-2.5 sm:text-base"
            >
              Home
            </a>
          </li>
          <li>
            <a
              href="#about"
              data-nav-link="about"
              class="nav-link block rounded-full px-3.5 py-2 text-sm font-bold sm:px-6 sm:py-2.5 sm:text-base"
            >
              About
            </a>
          </li>
          <li>
            <a
              href="#skills"
              data-nav-link="skills"
              class="nav-link block rounded-full px-3.5 py-2 text-sm font-bold sm:px-6 sm:py-2.5 sm:text-base"
            >
              Skills
            </a>
          </li>
          <li>
            <a
              href="#projects"
              data-nav-link="portfolio"
              class="nav-link block rounded-full px-3.5 py-2 text-sm font-bold sm:px-6 sm:py-2.5 sm:text-base"
            >
              Projects
            </a>
          </li>
          <li>
            <a
              href="#contact"
              data-nav-link="contact"
              class="nav-link block rounded-full px-3.5 py-2 text-sm font-bold sm:px-6 sm:py-2.5 sm:text-base"
            >
              Contact
            </a>
          </li>
        </ul>
        <button
          id="menu-toggle"
          type="button"
          class="flex h-10 w-10 items-center justify-center rounded-full text-white md:hidden"
          aria-controls="mobile-menu"
          aria-expanded="false"
          aria-label="Buka menu"
        >
          <svg
            id="icon-open"
            class="h-6 w-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg
            id="icon-close"
            class="hidden h-6 w-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
          </svg>
        </button>
      </nav>
    </header>
    <div
      id="mobile-menu"
      class="fixed inset-x-4 top-20 z-[60] hidden rounded-2xl border border-white/10 bg-slate-950 p-2 text-white shadow-2xl md:hidden"
    >
      <a
        href="#home"
        class="mobile-link block w-full rounded-xl px-4 py-3 text-left text-sm font-bold transition hover:bg-white/10"
        >Home</a
      >
      <a
        href="#about"
        class="mobile-link block w-full rounded-xl px-4 py-3 text-left text-sm font-bold transition hover:bg-white/10"
        >About</a
      >
      <a
        href="#skills"
        class="mobile-link block w-full rounded-xl px-4 py-3 text-left text-sm font-bold transition hover:bg-white/10"
        >Skills</a
      >
      <a
        href="#projects"
        class="mobile-link block w-full rounded-xl px-4 py-3 text-left text-sm font-bold transition hover:bg-white/10"
        >Projects</a
      >
      <a
        href="#contact"
        class="mobile-link block w-full rounded-xl px-4 py-3 text-left text-sm font-bold transition hover:bg-white/10"
        >Contact</a
      >
    </div>
    <main>
      <!-- Hero: dibuat tinggi supaya ada ruang scroll; isinya menempel (sticky) di layar -->
      <section
        id="home"
        data-nav="home"
        data-theme="dark"
        data-hero
        class="relative h-[230vh]"
      >
        <div class="sticky top-0 h-screen overflow-hidden bg-ink">
          <!-- Latar buram dari foto yang sama, mengisi sisi kiri-kanan -->
          <img
            src="assets/images/bg.jpg"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 z-0 h-full w-full scale-125 object-cover opacity-50 blur-2xl"
          />

          <!-- LAYER 1: foto background (tanpa orang) -->
          <div class="absolute inset-0 z-[1] flex items-center justify-center">
            <img
              data-hero-photo
              src="assets/images/bg.jpg"
              alt=""
              class="h-full w-full object-cover object-[40%_50%] will-change-transform md:w-auto md:max-w-none md:[mask-image:linear-gradient(to_right,transparent,#000_22%,#000_78%,transparent)] md:object-contain"
            />
          </div>

          <!-- LAYER 2: judul (di belakang orang) -->
          <div
            data-hero-title
            style="z-index: 10; padding-bottom: 47vh"
            class="absolute inset-0 flex items-center justify-center px-4 text-center opacity-0"
          >
            <h1
              style="letter-spacing: 0.08em; line-height: 1.05"
              class="text-5xl font-black text-white uppercase drop-shadow-[0_6px_30px_rgba(0,0,0,0.6)] sm:text-7xl lg:text-8xl"
            >
              Welcome to<br />my Portfolio
            </h1>
          </div>

          <!-- LAYER 3: orang (di depan judul) -->
          <div
            data-hero-photo
            style="z-index: 20"
            class="pointer-events-none absolute inset-0 will-change-transform"
          >
            <div
              class="absolute inset-x-0 flex justify-center"
              style="bottom: 15%; height: 58%"
            >
              <img
                src="assets/images/hero-person.png"
                alt="Satrio di jalur pendakian Gunung Seminung"
                style="height: 100%; width: auto; max-width: none"
              />
            </div>
          </div>

          <!-- "Pepohonan": bingkai gelap di tepi yang memudar saat di-scroll -->
          <div
            data-hero-trees
            class="pointer-events-none absolute inset-0 z-30 bg-[radial-gradient(ellipse_at_center,transparent_28%,rgba(2,10,5,0.94)_82%)]"
          ></div>

          <!-- Sapaan awal -->
          <div
            data-hero-intro
            class="absolute inset-x-0 bottom-5 z-40 px-4 sm:bottom-8 sm:px-6"
          >
            <div
              class="mx-auto flex max-w-4xl flex-col items-center gap-3 text-center sm:flex-row sm:gap-5 sm:text-left"
            >
              <img
                src="assets/images/profile.png"
                alt="Foto profil Satrio Dwi Saipul Bagus"
                class="h-16 w-16 shrink-0 rounded-full border-2 border-brand-300 object-cover shadow-lg sm:h-20 sm:w-20"
              />
              <div class="min-w-0 flex-1">
                <p
                  class="text-sm font-semibold tracking-[0.2em] text-brand-300 uppercase"
                >
                  Halo, saya
                </p>
                <h2 class="mt-1 text-xl font-extrabold sm:text-3xl">
                  Satrio Dwi Saipul Bagus
                </h2>
                <p class="mt-1 text-sm text-gray-200 sm:text-base">
                  Mahasiswa Teknik Informatika yang tertarik pada Web
                  Development dan Data Analysis. Saya senang membangun tampilan
                  web yang rapi, responsif, dan mudah digunakan.
                </p>
                <p class="mt-1 text-sm text-gray-300">
                  <span>Saya seorang </span
                  ><span
                    id="role-text"
                    class="inline-block font-semibold text-white transition-opacity duration-300"
                    >Web Developer</span
                  >
                </p>
                <div
                  class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start"
                >
                  <a
                    href="#projects"
                    class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-brand-500"
                    >Lihat Projects</a
                  >
                  <a
                    href="/cv/satrio-cv-draft.pdf"
                    download="Satrio-CV.pdf"
                    class="rounded-lg border border-white/30 bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/20"
                    >Download CV</a
                  >
                  <a
                    href="#about"
                    class="rounded-lg border border-white/30 bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/20"
                    >Tentang Saya</a
                  >
                </div>
                <div class="mt-3 flex justify-center gap-3 sm:justify-start">
                  <a
                    href="https://github.com/satriodwisaipulbagus-star"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 text-white transition hover:border-brand-300 hover:bg-brand-600"
                    aria-label="GitHub Satrio"
                  >
                    <svg
                      class="h-4 w-4"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      aria-hidden="true"
                    >
                      <path
                        d="M12 .5A12 12 0 0 0 8.2 23.9c.6.1.8-.3.8-.6v-2.2c-3.4.7-4.1-1.4-4.1-1.4-.6-1.4-1.4-1.8-1.4-1.8-1.1-.8.1-.8.1-.8 1.2.1 1.9 1.3 1.9 1.3 1.1 1.9 2.9 1.3 3.6 1 .1-.8.4-1.3.8-1.6-2.7-.3-5.5-1.3-5.5-6A4.7 4.7 0 0 1 5.5 9.2c-.1-.3-.6-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.3 11.3 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.7 1.6.2 2.9.1 3.2a4.7 4.7 0 0 1 1.3 3.3c0 4.7-2.8 5.7-5.5 6 .4.4.8 1.1.8 2.2v3.2c0 .3.2.7.8.6A12 12 0 0 0 12 .5Z"
                      />
                    </svg>
                  </a>
                  <a
                    href="mailto:satriodwisaipulbagus@gmail.com"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 text-white transition hover:border-brand-300 hover:bg-brand-600"
                    aria-label="Email Satrio"
                  >
                    <svg
                      class="h-4 w-4"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                      aria-hidden="true"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                      />
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Peralihan halus ke bagian About -->
          <div
            data-hero-fade
            class="pointer-events-none absolute inset-x-0 bottom-0 z-50 h-1/2 bg-linear-to-b from-transparent to-ink opacity-0"
          ></div>
        </div>
      </section>

      <section
        id="about"
        data-nav="about"
        data-theme="dark"
        style="padding-top: 70vh"
        class="contour-dark relative overflow-hidden bg-ink px-4 pb-20 sm:px-6"
      >
        <!-- Jeda kosong: menutup kontur, lalu memudar (bayangan) menuju About Me -->
        <div
          aria-hidden="true"
          style="
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 95vh;
            pointer-events: none;
            z-index: 0;
            background: linear-gradient(
              to bottom,
              #050510 0%,
              #050510 43%,
              rgba(5, 5, 16, 0) 100%
            );
          "
        ></div>

        <div class="mx-auto max-w-6xl" style="position: relative; z-index: 1">
          <h2
            style="margin-bottom: 11rem"
            class="reveal text-center text-5xl font-black tracking-tight sm:text-6xl lg:text-7xl"
          >
            About Me
          </h2>
          <div
            class="grid items-end gap-10 lg:grid-cols-[1fr_auto_1fr] lg:gap-14"
          >
            <!-- Kiri: sapaan + nama -->
            <div class="reveal order-2 text-center lg:order-1 lg:text-left">
              <p
                class="text-5xl font-extrabold tracking-tight text-brand-500 sm:text-6xl xl:text-7xl"
              >
                Hi, I'm
              </p>
              <h2
                class="mt-1 text-4xl leading-tight font-extrabold tracking-tight sm:text-5xl xl:text-6xl"
              >
                Satrio Dwi Saipul Bagus
              </h2>
            </div>

            <!-- Tengah: foto dengan efek kursor -->
            <div class="reveal order-1 flex justify-center lg:order-2">
              <style>
                /* Di dalam lingkaran kursor, foto dasar dihapus supaya foto kedua benar-benar menggantikannya */
                [data-photo-reveal].is-hover [data-photo-base] {
                  -webkit-mask-image: radial-gradient(
                    circle 95px at var(--mx, -300px) var(--my, -300px),
                    transparent 55%,
                    #000 100%
                  );
                  mask-image: radial-gradient(
                    circle 95px at var(--mx, -300px) var(--my, -300px),
                    transparent 55%,
                    #000 100%
                  );
                }
              </style>

              <div
                data-photo-reveal
                class="relative cursor-none"
                style="
                  width: min(22rem, 70vw);
                  aspect-ratio: 1;
                  transform: translate(0rem, 0rem);
                  overflow: hidden;
                  border-radius: 9999px;
                  border: 6px solid rgba(255, 255, 255, 0.9);
                  outline: 2px solid rgba(96, 165, 250, 0.35);
                  outline-offset: 8px;
                  background: #050510;
                  box-shadow: 0 18px 55px rgba(0, 0, 0, 0.65);
                "
              >
                <img
                  data-photo-base
                  src="assets/images/profile.png"
                  alt="Foto Satrio Dwi Saipul Bagus"
                  class="absolute inset-0 h-full w-full object-cover"
                  style="object-position: 60% 75%; transform: translateX(4%)"
                />
                <img
                  data-reveal-layer
                  src="assets/images/profilee2.jpg"
                  alt=""
                  aria-hidden="true"
                  class="reveal-layer absolute inset-0 h-full w-full object-cover"
                  style="object-position: 60% 50%"
                />
                <span
                  data-reveal-dot
                  class="pointer-events-none absolute top-0 left-0 hidden h-3 w-3 rounded-full bg-white shadow lg:block"
                  style="
                    transform: translate(var(--mx, -300px), var(--my, -300px))
                      translate(-50%, -50%);
                  "
                ></span>
              </div>
            </div>

            <!-- Kanan: paragraf + tombol -->
            <div class="reveal order-3 text-center lg:text-left">
              <p class="leading-relaxed text-gray-300 sm:text-lg">
                Mahasiswa Teknik Informatika di
                <span class="font-semibold text-white"
                  >Universitas Teknokrat Indonesia</span
                >
                yang tertarik pada Web Development dan Data Analysis. Saya
                senang membangun tampilan web yang rapi, responsif, dan mudah
                digunakan.
              </p>
              <div
                class="mt-8 flex flex-wrap justify-center gap-3 lg:justify-start"
              >
                <a
                  href="#projects"
                  class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-5 py-3 font-bold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-500"
                >
                  <svg
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"
                    />
                  </svg>
                  Lihat Proyek
                </a>
              </div>
              <div class="mt-5 flex justify-center gap-3 lg:justify-start">
                <a
                  href="https://github.com/satriodwisaipulbagus-star"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition hover:-translate-y-0.5 hover:border-brand-400 hover:bg-brand-600"
                  aria-label="GitHub Satrio"
                >
                  <svg
                    class="h-5 w-5"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      d="M12 .5A12 12 0 0 0 8.2 23.9c.6.1.8-.3.8-.6v-2.2c-3.4.7-4.1-1.4-4.1-1.4-.6-1.4-1.4-1.8-1.4-1.8-1.1-.8.1-.8.1-.8 1.2.1 1.9 1.3 1.9 1.3 1.1 1.9 2.9 1.3 3.6 1 .1-.8.4-1.3.8-1.6-2.7-.3-5.5-1.3-5.5-6A4.7 4.7 0 0 1 5.5 9.2c-.1-.3-.6-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.3 11.3 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.7 1.6.2 2.9.1 3.2a4.7 4.7 0 0 1 1.3 3.3c0 4.7-2.8 5.7-5.5 6 .4.4.8 1.1.8 2.2v3.2c0 .3.2.7.8.6A12 12 0 0 0 12 .5Z"
                    />
                  </svg>
                </a>
                <a
                  href="mailto:satriodwisaipulbagus@gmail.com"
                  class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white transition hover:-translate-y-0.5 hover:border-brand-400 hover:bg-brand-600"
                  aria-label="Email Satrio"
                >
                  <svg
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                    />
                  </svg>
                </a>
              </div>
            </div>
          </div>

          <!-- Education & Experience -->
          <div class="mt-24 grid gap-14 lg:grid-cols-2 lg:gap-20">
            <div>
              <h3 class="mb-8 text-2xl font-extrabold">Education</h3>
              <ol class="relative space-y-8">
                <span
                  class="absolute top-5 bottom-5 left-5 w-px bg-white/15"
                  aria-hidden="true"
                ></span>
                <li class="tl-item relative flex gap-4 sm:gap-5">
                  <span
                    class="tl-num relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-800 text-sm font-bold transition"
                    >1</span
                  >
                  <div class="min-w-0 flex-1">
                    <div
                      class="flex flex-wrap items-center justify-between gap-2"
                    >
                      <p class="text-lg font-bold">
                        Universitas Teknokrat Indonesia
                      </p>

                      <span
                        class="rounded-full border border-white/15 px-3 py-1 text-xs text-gray-300"
                        >2024 – Sekarang</span
                      >
                    </div>
                    <p class="mt-1 text-xl font-extrabold">
                      Teknik Informatika
                    </p>
                    <p
                      class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-400"
                    >
                      Fakultas Teknik dan Ilmu Komputer
                      <span
                        class="rounded-md border border-white/15 px-2 py-0.5 text-xs text-gray-200"
                        >S1</span
                      >
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-gray-300">
                      Menempuh pendidikan sarjana pada bidang Teknik
                      Informatika.
                    </p>
                  </div>
                </li>
                <li class="tl-item relative flex gap-4 sm:gap-5">
                  <span
                    class="tl-num relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-800 text-sm font-bold transition"
                    >2</span
                  >
                  <div class="min-w-0 flex-1">
                    <div
                      class="flex flex-wrap items-center justify-between gap-2"
                    >
                      <p class="text-lg font-bold">SMKN 1 Way Panji</p>
                      <span
                        class="rounded-full border border-white/15 px-3 py-1 text-xs text-gray-300"
                        >2021 – 2024</span
                      >
                    </div>
                    <p class="mt-1 text-xl font-extrabold">
                      Sekolah Menengah Kejuruan
                    </p>
                    <p
                      class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-400"
                    >
                      Way Panji, Lampung Selatan
                      <span
                        class="rounded-md border border-white/15 px-2 py-0.5 text-xs text-gray-200"
                        >SMK</span
                      >
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-gray-300">
                      Pendidikan kejuruan sebelum melanjutkan studi Teknik
                      Informatika.
                    </p>
                  </div>
                </li>
              </ol>
            </div>
            <div>
              <h3 class="mb-8 text-2xl font-extrabold">Experience</h3>
              <ol class="relative space-y-8">
                <span
                  class="absolute top-5 bottom-5 left-5 w-px bg-white/15"
                  aria-hidden="true"
                ></span>
                <li class="tl-item relative flex gap-4 sm:gap-5">
                  <span
                    class="tl-num relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-800 text-sm font-bold transition"
                    >1</span
                  >
                  <div class="min-w-0 flex-1">
                    <div
                      class="flex flex-wrap items-center justify-between gap-2"
                    >
                      <p class="text-lg font-bold">Proyek Mandiri</p>

                      <span
                        class="rounded-full border border-white/15 px-3 py-1 text-xs text-gray-300"
                        >2026</span
                      >
                    </div>
                    <p class="mt-1 text-xl font-extrabold">
                      Front-end Developer
                    </p>
                    <p
                      class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-400"
                    >
                      Website portfolio pribadi
                      <span
                        class="rounded-md border border-white/15 px-2 py-0.5 text-xs text-gray-200"
                        >Personal</span
                      >
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-gray-300">
                      Membangun halaman portfolio responsif menggunakan HTML,
                      Tailwind CSS, dan JavaScript.
                    </p>
                  </div>
                </li>
              </ol>
            </div>
          </div>
        </div>
      </section>

      <section
        id="skills"
        data-nav="skills"
        data-theme="dark"
        class="contour-dark bg-ink px-4 py-20 sm:px-6"
      >
        <div class="mx-auto max-w-6xl">
          <div class="reveal mb-12">
            <p
              class="text-sm font-semibold tracking-widest text-brand-600 uppercase dark:text-brand-400"
            >
              Kemampuan
            </p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
              Skills
            </h2>
          </div>

          <!-- Diisi oleh public/js/portfolio.js dari GET /api/portfolio/skills -->
          <div
            id="skills-container"
            class="grid gap-6 md:grid-cols-2 lg:grid-cols-4"
            aria-live="polite"
          ></div>
        </div>
      </section>
      <!-- Tulisan raksasa yang membesar saat di-scroll, lalu "membuka" halaman portofolio yang terang -->
      <section
        id="portfolio"
        data-nav="portfolio"
        data-theme="dark"
        data-stage
        class="relative h-[260vh]"
      >
        <div
          class="contour-dark sticky top-0 flex h-screen items-center justify-center overflow-hidden bg-ink"
        >
          <h2
            data-stage-title
            class="-rotate-3 text-[21vw] leading-none font-black tracking-tight whitespace-nowrap text-gray-50 uppercase will-change-transform select-none"
          >
            Projects
          </h2>
          <div
            data-stage-light
            class="pointer-events-none absolute inset-0 bg-gray-50 opacity-0"
          ></div>
        </div>
      </section>

      <section
        id="projects"
        data-nav="portfolio"
        data-theme="light"
        class="contour-light bg-gray-50 px-4 pt-32 pb-20 text-gray-900 sm:px-6"
      >
        <div class="mx-auto max-w-6xl">
          <h2
            class="reveal text-center text-5xl font-black tracking-tight text-gray-950 sm:text-6xl"
          >
            Projects
          </h2>
          <div
            class="reveal mx-auto mt-8 grid max-w-3xl grid-cols-3 gap-2 rounded-2xl bg-white p-2 shadow-lg shadow-slate-900/5"
            role="tablist"
          >
            <button
              type="button"
              role="tab"
              data-tab="projects"
              class="tab-btn is-active flex flex-col items-center gap-1.5 rounded-xl px-2 py-4 text-sm font-bold sm:text-base"
            >
              <svg
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"
                />
              </svg>
              Projects</button
            ><button
              type="button"
              role="tab"
              data-tab="certificates"
              class="tab-btn flex flex-col items-center gap-1.5 rounded-xl px-2 py-4 text-sm font-bold sm:text-base"
            >
              <svg
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 15a6 6 0 100-12 6 6 0 000 12zm-3 4.5L12 17l3 2.5V14.5a8 8 0 01-6 0v5z"
                />
              </svg>
              Certificates</button
            ><button
              type="button"
              role="tab"
              data-tab="awards"
              class="tab-btn flex flex-col items-center gap-1.5 rounded-xl px-2 py-4 text-sm font-bold sm:text-base"
            >
              <svg
                class="h-6 w-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M8 21h8m-4-4v4m-5-18h10v5a5 5 0 01-10 0V3zm10 2h3v2a3 3 0 01-3 3M7 5H4v2a3 3 0 003 3"
                />
              </svg>
              Awards
            </button>
          </div>
          <div data-panel="projects" class="mt-12">
            <!-- Pencarian proyek (debounce 350 ms, memfilter di sisi klien) -->
            <div class="mb-6 flex justify-end px-1">
              <label for="search-project" class="sr-only">Cari proyek</label>
              <input
                id="search-project"
                type="search"
                placeholder="Cari nama proyek atau teknologi..."
                autocomplete="off"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 transition focus:border-brand-500 focus:ring-2 focus:ring-brand-400/40 focus:outline-none sm:w-80"
              />
            </div>
            <!-- Diisi oleh public/js/portfolio.js dari GET /api/portfolio/projects -->
            <div
              id="projects-container"
              class="grid grid-cols-1 gap-6 px-1 pt-1 pb-8 md:grid-cols-2 lg:grid-cols-3"
              aria-live="polite"
            ></div>
          </div>
          <div
            id="certificates-container"
            data-panel="certificates"
            class="mt-12 grid hidden grid-cols-1 gap-5 md:grid-cols-2"
          >
            <!-- Diisi oleh public/js/portfolio.js dari GET /api/portfolio/certificates -->
          </div>
          <div data-panel="awards" class="mt-12 hidden">
            <p class="text-center text-gray-600">
              Belum ada penghargaan yang ditampilkan.
            </p>
          </div>
        </div>
      </section>
      <style>
        #memories {
          --span: 331;
          height: calc(100vh + var(--span) * 1vh);
        }
        #memories .mem {
          left: 50%;
          top: 50%;
          will-change: transform, opacity, translate, scale;
        }
      </style>

      <section
        id="memories"
        data-nav="portfolio"
        data-theme="light"
        data-memories
        data-span="331"
        data-step="24"
        class="relative text-gray-900"
      >
        <div
          class="contour-light bg-gray-50"
          style="position: sticky; top: 0; height: 100vh; overflow: hidden"
        >
          <div
            data-memories-title
            class="pointer-events-none text-center"
            style="
              position: absolute;
              top: 6.5rem;
              left: 0;
              right: 0;
              z-index: 100;
            "
          >
            <p
              class="text-sm font-bold tracking-widest text-brand-600 uppercase"
            >
              Kenangan
            </p>
            <h2 class="mt-1 text-3xl font-black tracking-tight sm:text-4xl">
              Memories
            </h2>
          </div>

          <figure
            data-memory
            data-index="0"
            data-seed="0"
            data-depth="3"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
              >Gunung Seminung</span
            >

            <img
              src="assets/images/memories/1.jpeg"
              alt="Gunung Seminung"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="1"
            data-seed="1"
            data-depth="2"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/2.jpeg"
              alt="Kenangan 2"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="2"
            data-seed="2"
            data-depth="1"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/3.jpeg"
              alt="Kenangan 3"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="3"
            data-seed="3"
            data-depth="3"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/4.jpeg"
              alt="Kenangan 4"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="4"
            data-seed="4"
            data-depth="2"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/5.jpeg"
              alt="Kenangan 5"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="5"
            data-seed="5"
            data-depth="1"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/6.jpeg"
              alt="Kenangan 6"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="6"
            data-seed="6"
            data-depth="3"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/7.jpeg"
              alt="Kenangan 7"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="7"
            data-seed="7"
            data-depth="2"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/8.jpeg"
              alt="Kenangan 8"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
          <figure
            data-memory
            data-index="8"
            data-seed="8"
            data-depth="1"
            class="mem w-[50vw] overflow-hidden rounded-2xl bg-linear-to-br from-brand-200 to-brand-500 shadow-xl shadow-slate-900/20 md:w-[clamp(165px,19vw,350px)]"
            style="
              position: absolute;
              translate: -50% -50%;
              aspect-ratio: 3/4;
              margin: 0;
              opacity: 0;
              visibility: hidden;
            "
          >
            <span
              class="absolute inset-0 flex items-center justify-center px-3 text-center text-sm font-bold text-white/90"
              aria-hidden="true"
            ></span>

            <img
              src="assets/images/memories/9.jpeg"
              alt="Kenangan 9"
              loading="lazy"
              decoding="async"
              draggable="false"
              style="
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
              "
              onerror="this.remove()"
            />
          </figure>
        </div>
      </section>

      <section
        id="contact"
        data-nav="contact"
        data-theme="light"
        class="contour-light bg-gray-50 px-4 pt-28 pb-24 text-gray-900 sm:px-6"
      >
        <div class="mx-auto max-w-6xl">
          <div class="reveal mb-12">
            <p
              class="text-sm font-semibold tracking-widest text-brand-600 uppercase"
            >
              Contact
            </p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
              Hubungi Saya
            </h2>
          </div>

          <div class="grid gap-12 lg:grid-cols-2">
            <!-- Info kontak -->
            <div>
              <p class="max-w-md leading-relaxed text-gray-600">
                Punya pertanyaan, ide proyek, atau ingin berkolaborasi? Kirim
                pesan melalui formulir atau hubungi saya lewat kontak berikut.
              </p>

              <ul class="mt-8 space-y-4">
                <li class="flex items-center gap-4">
                  <span
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700"
                  >
                    <svg
                      class="h-5 w-5"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                      aria-hidden="true"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                      />
                    </svg>
                  </span>
                  <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <a
                      href="mailto:satriodwisaipulbagus@gmail.com"
                      class="font-medium hover:text-brand-600"
                      >satriodwisaipulbagus@gmail.com</a
                    >
                  </div>
                </li>

                <li class="flex items-center gap-4">
                  <span
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700"
                  >
                    <svg
                      class="h-5 w-5"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                      aria-hidden="true"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                      />
                    </svg>
                  </span>
                  <div>
                    <p class="text-sm text-gray-500">Lokasi</p>
                    <p class="font-medium">Bandar Lampung, Indonesia</p>
                  </div>
                </li>

                <li class="flex items-center gap-4">
                  <span
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700"
                  >
                    <svg
                      class="h-5 w-5"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                      aria-hidden="true"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"
                      />
                    </svg>
                  </span>
                  <div>
                    <p class="text-sm text-gray-500">GitHub</p>
                    <a
                      href="https://github.com/satriodwisaipulbagus-star"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="font-medium hover:text-brand-600"
                      >github.com/satriodwisaipulbagus-star</a
                    >
                  </div>
                </li>
              </ul>
              <!-- Widget statistik dari GitHub REST API (api.github.com) -->
              <div id="github-stats-container" class="mt-8"></div>
            </div>

            <!-- Formulir: membuka aplikasi email dengan pesan yang sudah terisi -->
            <!-- Formulir dikirim lewat fetch() ke POST /api/portfolio/messages -->
            <form
              id="contact-form"
              novalidate
              class="reveal space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-xl shadow-slate-900/10 sm:p-8"
            >
              <!-- Toast notifikasi sukses / gagal -->
              <div id="toast-notification" class="hidden" role="status" aria-live="polite"></div>
              <div>
                <label for="sender_name" class="mb-1.5 block text-sm font-medium"
                  >Nama</label
                >
                <input
                  id="sender_name"
                  name="sender_name"
                  type="text"
                  maxlength="100" autocomplete="name"
                  placeholder="Nama lengkap Anda"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:border-brand-500 focus:ring-2 focus:ring-brand-400/40 focus:outline-none"
                />
                <p id="error-sender_name" class="mt-1 hidden text-xs text-red-500" role="alert"></p>
              </div>
              <div>
                <label for="sender_email" class="mb-1.5 block text-sm font-medium"
                  >Email</label
                >
                <input
                  id="sender_email"
                  name="sender_email"
                  type="email"
                  maxlength="255" autocomplete="email"
                  placeholder="nama@email.com"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:border-brand-500 focus:ring-2 focus:ring-brand-400/40 focus:outline-none"
                />
                <p id="error-sender_email" class="mt-1 hidden text-xs text-red-500" role="alert"></p>
              </div>
              <div>
                <label for="subject" class="mb-1.5 block text-sm font-medium"
                  >Subjek</label
                >
                <input
                  id="subject"
                  name="subject"
                  type="text"
                  maxlength="150"
                  placeholder="Topik pesan"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:border-brand-500 focus:ring-2 focus:ring-brand-400/40 focus:outline-none"
                />
                <p id="error-subject" class="mt-1 hidden text-xs text-red-500" role="alert"></p>
              </div>
              <div>
                <label for="body" class="mb-1.5 block text-sm font-medium"
                  >Pesan</label
                >
                <textarea
                  id="body"
                  name="body"
                  rows="5"
                  maxlength="2000"
                  placeholder="Tulis pesan Anda di sini..."
                  class="w-full resize-y rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:border-brand-500 focus:ring-2 focus:ring-brand-400/40 focus:outline-none"
                ></textarea>
                <p id="error-body" class="mt-1 hidden text-xs text-red-500" role="alert"></p>
              </div>
              <button
                type="submit"
                id="btn-submit-message"
                class="w-full rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 focus:outline-none flex items-center justify-center gap-2 disabled:cursor-not-allowed disabled:opacity-70"
              >
                <span id="btn-text">Kirim Pesan</span>
                <svg id="btn-spinner" class="hidden h-5 w-5 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
              </button>
            </form>
          </div>
        </div>
      </section>
    </main>

    <footer
      class="border-t border-gray-200 bg-gray-100 px-4 py-10 sm:px-6 dark:border-gray-800 dark:bg-gray-900"
    >
      <div
        class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 md:flex-row"
      >
        <a href="#home" class="text-lg font-bold tracking-tight">
          Portfolio
          <span class="text-brand-600 dark:text-brand-400">Satrio</span>
        </a>

        <ul
          class="flex flex-wrap justify-center gap-6 text-sm text-gray-600 dark:text-gray-400"
        >
          <li>
            <a
              href="#about"
              class="transition hover:text-brand-600 dark:hover:text-brand-400"
              >About</a
            >
          </li>
          <li>
            <a
              href="#skills"
              class="transition hover:text-brand-600 dark:hover:text-brand-400"
              >Skills</a
            >
          </li>
          <li>
            <a
              href="#projects"
              class="transition hover:text-brand-600 dark:hover:text-brand-400"
              >Projects</a
            >
          </li>
          <li>
            <a
              href="#contact"
              class="transition hover:text-brand-600 dark:hover:text-brand-400"
              >Contact</a
            >
          </li>
        </ul>

        <p class="text-sm text-gray-500 dark:text-gray-400">
          &copy; <span id="year">2026</span> Satrio Dwi Saipul Bagus. All Rights
          Reserved.
        </p>
        <div class="flex items-center gap-3" aria-label="Tautan sosial">
          <a
            href="https://github.com/satriodwisaipulbagus-star"
            target="_blank"
            rel="noopener noreferrer"
            class="flex h-9 w-9 items-center justify-center rounded-full border border-gray-300 text-gray-600 transition hover:border-brand-500 hover:text-brand-600 dark:border-gray-700 dark:text-gray-300"
            aria-label="GitHub Satrio"
          >
            <svg
              class="h-4 w-4"
              fill="currentColor"
              viewBox="0 0 24 24"
              aria-hidden="true"
            >
              <path
                d="M12 .5A12 12 0 0 0 8.2 23.9c.6.1.8-.3.8-.6v-2.2c-3.4.7-4.1-1.4-4.1-1.4-.6-1.4-1.4-1.8-1.4-1.8-1.1-.8.1-.8.1-.8 1.2.1 1.9 1.3 1.9 1.3 1.1 1.9 2.9 1.3 3.6 1 .1-.8.4-1.3.8-1.6-2.7-.3-5.5-1.3-5.5-6A4.7 4.7 0 0 1 5.5 9.2c-.1-.3-.6-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.3 11.3 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.7 1.6.2 2.9.1 3.2a4.7 4.7 0 0 1 1.3 3.3c0 4.7-2.8 5.7-5.5 6 .4.4.8 1.1.8 2.2v3.2c0 .3.2.7.8.6A12 12 0 0 0 12 .5Z"
              />
            </svg>
          </a>
          <a
            href="mailto:satriodwisaipulbagus@gmail.com"
            class="flex h-9 w-9 items-center justify-center rounded-full border border-gray-300 text-gray-600 transition hover:border-brand-500 hover:text-brand-600 dark:border-gray-700 dark:text-gray-300"
            aria-label="Email Satrio"
          >
            <svg
              class="h-4 w-4"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
              aria-hidden="true"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
              />
            </svg>
          </a>
        </div>
      </div>
    </footer>

    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
    <!-- Integrasi Fetch API (Latihan 6) -->
    <script src="{{ asset('js/portfolio.js') }}" defer></script>
  </body>
</html>