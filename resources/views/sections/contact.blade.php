@php
  $base = 'w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-brand-400/40';
  $field = fn (string $name) => $base . ' ' . ($errors->has($name)
      ? 'border-red-500'
      : 'border-gray-300 focus:border-brand-500');
@endphp

<section id="contact" data-nav="contact" data-theme="light" class="contour-light bg-gray-50 px-4 pt-28 pb-24 text-gray-900 sm:px-6">
  <div class="mx-auto max-w-6xl">

    <div class="reveal mb-12">
      <p class="text-sm font-semibold uppercase tracking-widest text-brand-600">Contact</p>
      <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Hubungi Saya</h2>
    </div>

    <!-- Pesan hasil pengiriman -->
    @if (session('status'))
      <p class="mb-8 rounded-lg bg-brand-100 px-4 py-3 text-sm font-medium text-brand-800" role="status">{{ session('status') }}</p>
    @endif
    @if (session('error'))
      <p class="mb-8 rounded-lg bg-red-100 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ session('error') }}</p>
    @endif
    @if ($errors->any())
      <p class="mb-8 rounded-lg bg-red-100 px-4 py-3 text-sm font-medium text-red-800" role="alert">Pesan belum terkirim. Periksa kembali isian di formulir.</p>
    @endif

    <div class="grid gap-12 lg:grid-cols-2">

      <!-- Info kontak -->
      <div>
        <p class="max-w-md leading-relaxed text-gray-600">
          Punya pertanyaan, ide proyek, atau ingin berkolaborasi? Kirim pesan
          melalui formulir atau hubungi saya lewat kontak berikut.
        </p>

        <ul class="mt-8 space-y-4">
          <li class="flex items-center gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </span>
            <div>
              <p class="text-sm text-gray-500">Email</p>
              <a href="mailto:satrio@example.com" class="font-medium hover:text-brand-600">satrio@example.com</a>
            </div>
          </li>

          <li class="flex items-center gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </span>
            <div>
              <p class="text-sm text-gray-500">Lokasi</p>
              <p class="font-medium">Bandar Lampung, Indonesia</p>
            </div>
          </li>

          <li class="flex items-center gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
              </svg>
            </span>
            <div>
              <p class="text-sm text-gray-500">GitHub</p>
              <a href="https://github.com/" target="_blank" rel="noopener noreferrer" class="font-medium hover:text-brand-600">github.com/username</a>
            </div>
          </li>
        </ul>
      </div>

      <!-- Formulir: dikirim ke server dan disimpan di database -->
      <form id="contact-form" method="POST" action="{{ route('contact.store') }}"
        class="reveal space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-xl shadow-slate-900/10 sm:p-8">
        @csrf

        <!-- Jebakan bot: tersembunyi dari manusia, jangan diisi -->
        <div class="hidden" aria-hidden="true">
          <label for="website">Jangan diisi</label>
          <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>

        <div>
          <label for="name" class="mb-1.5 block text-sm font-medium">Nama</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" placeholder="Nama lengkap Anda"
            class="{{ $field('name') }}">
          @error('name')
            <p class="mt-1.5 text-sm text-red-600" role="alert">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" placeholder="nama@email.com"
            class="{{ $field('email') }}">
          @error('email')
            <p class="mt-1.5 text-sm text-red-600" role="alert">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="subject" class="mb-1.5 block text-sm font-medium">Subjek</label>
          <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required maxlength="150" placeholder="Topik pesan"
            class="{{ $field('subject') }}">
          @error('subject')
            <p class="mt-1.5 text-sm text-red-600" role="alert">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="message" class="mb-1.5 block text-sm font-medium">Pesan</label>
          <textarea id="message" name="message" rows="5" required maxlength="2000" placeholder="Tulis pesan Anda di sini..."
            class="resize-y {{ $field('message') }}">{{ old('message') }}</textarea>
          @error('message')
            <p class="mt-1.5 text-sm text-red-600" role="alert">{{ $message }}</p>
          @enderror
        </div>

        <button type="submit"
          class="w-full rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2">
          Kirim Pesan
        </button>
      </form>

    </div>
  </div>
</section>