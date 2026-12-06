@php
  $skill = $skill ?? null;
  $method = $method ?? null;

  $inputBase = 'w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-brand-400/40 dark:bg-gray-950 dark:text-gray-100 dark:placeholder-gray-500';
  $fieldClass = fn (string $field) => $inputBase . ' ' . ($errors->has($field)
      ? 'border-red-500'
      : 'border-gray-300 focus:border-brand-500 dark:border-gray-700');
@endphp

<form method="POST" action="{{ $action }}" novalidate
  class="space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 dark:border-gray-800 dark:bg-gray-900">
  @csrf
  @if ($method)
    @method($method)
  @endif

  <div>
    <label for="name" class="mb-1.5 block text-sm font-medium">Nama skill</label>
    <input id="name" name="name" type="text" value="{{ old('name', $skill?->name) }}" required maxlength="50"
      placeholder="Contoh: Python" class="{{ $fieldClass('name') }}">
    @error('name')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="category" class="mb-1.5 block text-sm font-medium">Kategori</label>
    <select id="category" name="category" required class="{{ $fieldClass('category') }}">
      <option value="">Pilih kategori</option>
      @foreach ($categories as $category)
        <option value="{{ $category }}" @selected(old('category', $skill?->category) === $category)>{{ $category }}</option>
      @endforeach
    </select>
    @error('category')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="level" class="mb-1.5 block text-sm font-medium">Level (0 sampai 100)</label>
    <input id="level" name="level" type="number" min="0" max="100" step="1" value="{{ old('level', $skill?->level) }}" required
      placeholder="Contoh: 70" class="{{ $fieldClass('level') }}">
    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Isi sesuai kemampuan yang sebenarnya, karena angka ini tampil sebagai bar di halaman publik.</p>
    @error('level')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="sort_order" class="mb-1.5 block text-sm font-medium">Urutan (opsional)</label>
    <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $skill?->sort_order) }}"
        placeholder="{{ $skill ? 'Kosongkan untuk mempertahankan urutan' : 'Kosongkan untuk menaruh di paling akhir' }}" class="{{ $fieldClass('sort_order') }}">
    @error('sort_order')
      <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div class="flex flex-wrap items-center gap-4 pt-2">
    <button type="submit"
      class="rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
      {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.skills.index') }}" class="text-sm font-medium text-gray-600 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400">Batal</a>
  </div>
</form>