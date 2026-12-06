@php
  $project = $project ?? null;
  $method = $method ?? null;

  $inputBase = 'w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-brand-400/40 dark:bg-gray-950 dark:text-gray-100 dark:placeholder-gray-500';
  $fieldClass = fn (string $field) => $inputBase . ' ' . ($errors->has($field)
      ? 'border-red-500'
      : 'border-gray-300 focus:border-brand-500 dark:border-gray-700');

  $techValue = old('tech', $project ? implode(', ', $project->tech ?? []) : '');

  // Setelah validasi gagal, ikuti isian lama. Jika tidak, ikuti data proyek.
  $featured = session()->hasOldInput()
      ? (bool) old('is_featured')
      : (bool) ($project?->is_featured ?? false);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate
  class="space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 dark:border-gray-800 dark:bg-gray-900">
  @csrf
  @if ($method)
    @method($method)
  @endif

  <div>
    <label for="title" class="mb-1.5 block text-sm font-medium">Judul proyek</label>
    <input id="title" name="title" type="text" value="{{ old('title', $project?->title) }}" required maxlength="100"
      placeholder="Contoh: Aplikasi Kasir" class="{{ $fieldClass('title') }}">
    @error('title')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="description" class="mb-1.5 block text-sm font-medium">Deskripsi</label>
    <textarea id="description" name="description" rows="5" required maxlength="1000"
      placeholder="Jelaskan proyek ini dalam beberapa kalimat..." class="resize-y {{ $fieldClass('description') }}">{{ old('description', $project?->description) }}</textarea>
    @error('description')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="tech" class="mb-1.5 block text-sm font-medium">Teknologi yang digunakan</label>
    <input id="tech" name="tech" type="text" value="{{ $techValue }}" required maxlength="255"
      placeholder="Contoh: Laravel, MySQL, Tailwind CSS" class="{{ $fieldClass('tech') }}">
    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Pisahkan dengan koma. Maksimal 8 teknologi.</p>
    @error('tech')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="image" class="mb-1.5 block text-sm font-medium">Gambar proyek</label>

    @if ($project?->image_url)
      <div class="mb-3 flex items-center gap-4">
        <img src="{{ $project->image_url }}" alt="Gambar saat ini" onerror="this.remove()"
          class="h-20 w-36 rounded-lg border border-gray-200 object-cover dark:border-gray-800">
        <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
          <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-400">
          Hapus gambar ini
        </label>
      </div>
    @endif

    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
      class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-800 hover:file:bg-brand-200 dark:text-gray-400 dark:file:bg-brand-900/40 dark:file:text-brand-300">
    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
      JPG, PNG, atau WebP. Maksimal 2 MB. Rasio 16:9 (misalnya 1280×720) paling pas.
      @if ($project?->image_url) Biarkan kosong untuk mempertahankan gambar saat ini. @endif
    </p>
    @error('image')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div class="grid gap-5 sm:grid-cols-2">
    <div>
      <label for="demo_url" class="mb-1.5 block text-sm font-medium">Tautan demo (opsional)</label>
      <input id="demo_url" name="demo_url" type="text" inputmode="url" value="{{ old('demo_url', $project?->demo_url) }}" maxlength="255"
        placeholder="https://..." class="{{ $fieldClass('demo_url') }}">
      @error('demo_url')
        <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="github_url" class="mb-1.5 block text-sm font-medium">Tautan GitHub (opsional)</label>
      <input id="github_url" name="github_url" type="text" inputmode="url" value="{{ old('github_url', $project?->github_url) }}" maxlength="255"
        placeholder="https://github.com/..." class="{{ $fieldClass('github_url') }}">
      @error('github_url')
        <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
      @enderror
    </div>
  </div>
  <p class="-mt-2 text-xs text-gray-500 dark:text-gray-400">Tombol Demo dan GitHub di halaman publik hanya tampil jika tautannya diisi.</p>

  <div class="grid gap-5 sm:grid-cols-2">
    <div>
      <label for="sort_order" class="mb-1.5 block text-sm font-medium">Urutan (opsional)</label>
      <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $project?->sort_order) }}"
        placeholder="{{ $project ? 'Kosongkan untuk mempertahankan urutan' : 'Kosongkan untuk menaruh di paling akhir' }}"
        class="{{ $fieldClass('sort_order') }}">
      @error('sort_order')
        <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
      @enderror
    </div>

    <div class="flex items-end pb-2.5">
      <label class="flex items-center gap-2 text-sm font-medium">
        <input type="checkbox" name="is_featured" value="1" @checked($featured)
          class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-400">
        Tampilkan di beranda (proyek unggulan)
      </label>
    </div>
  </div>

  <div class="flex flex-wrap items-center gap-4 pt-2">
    <button type="submit"
      class="rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
      {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.projects.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400">Batal</a>
  </div>
</form>