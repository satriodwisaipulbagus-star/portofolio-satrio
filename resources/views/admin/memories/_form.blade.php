@php
  $memory = $memory ?? null;
  $method = $method ?? null;

  $inputBase = 'w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-brand-400/40 dark:bg-gray-950 dark:text-gray-100 dark:placeholder-gray-500';
  $fieldClass = fn (string $field) => $inputBase . ' ' . ($errors->has($field)
      ? 'border-red-500'
      : 'border-gray-300 focus:border-brand-500 dark:border-gray-700');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate
  class="space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 dark:border-gray-800 dark:bg-gray-900">
  @csrf
  @if ($method)
    @method($method)
  @endif

  <div>
    <label for="image" class="mb-1.5 block text-sm font-medium">Foto {{ $memory ? '' : '(wajib)' }}</label>

    @if ($memory?->image_url)
      <img src="{{ $memory->image_url }}" alt="Foto saat ini" onerror="this.remove()"
        class="mb-3 h-40 w-32 rounded-lg border border-gray-200 object-cover dark:border-gray-800">
    @endif

    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
      class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-800 hover:file:bg-brand-200 dark:text-gray-400 dark:file:bg-brand-900/40 dark:file:text-brand-300">
    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
      JPG, PNG, atau WebP. Maksimal 5 MB. Rasio potret 3:4 paling pas.
      @if ($memory) Biarkan kosong untuk mempertahankan foto saat ini. @endif
    </p>
    @error('image')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="caption" class="mb-1.5 block text-sm font-medium">Keterangan (opsional)</label>
    <input id="caption" name="caption" type="text" value="{{ old('caption', $memory?->caption) }}" maxlength="60"
      placeholder="Contoh: Gunung Seminung" class="{{ $fieldClass('caption') }}">
    @error('caption')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="sort_order" class="mb-1.5 block text-sm font-medium">Urutan (opsional)</label>
    <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $memory?->sort_order) }}"
      placeholder="{{ $memory ? 'Kosongkan untuk mempertahankan urutan' : 'Kosongkan untuk menaruh di paling akhir' }}"
      class="{{ $fieldClass('sort_order') }}">
    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Angka kecil tampil lebih dulu (lebih atas) di halaman Memories.</p>
    @error('sort_order')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div class="flex flex-wrap items-center gap-4 pt-2">
    <button type="submit"
      class="rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
      {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.memories.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400">Batal</a>
  </div>
</form>
