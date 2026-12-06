@extends('layouts.admin')

@section('title', 'Memories')
@section('heading', 'Memories')

@section('content')
<div class="mx-auto max-w-6xl">

  <div class="flex flex-wrap items-center justify-between gap-4">
    <p class="text-gray-600 dark:text-gray-400">
      Total <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $memories->count() }}</span> foto kenangan.
      Foto ke-11 dan seterusnya otomatis disusun lebih ke bawah.
    </p>

    <a href="{{ route('admin.memories.create') }}"
      class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-950">
      + Tambah Foto
    </a>
  </div>

  <div class="mt-6 overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
    <table class="w-full min-w-150 text-left text-sm">
      <thead class="border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500 dark:border-gray-800 dark:text-gray-400">
        <tr>
          <th class="px-6 py-3 font-semibold">Urutan</th>
          <th class="px-6 py-3 font-semibold">Foto</th>
          <th class="px-6 py-3 font-semibold">Keterangan</th>
          <th class="px-6 py-3 text-right font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
        @forelse ($memories as $memory)
          @php $confirmText = 'Hapus foto kenangan ini beserta filenya? Tindakan ini tidak bisa dibatalkan.'; @endphp
          <tr>
            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $memory->sort_order }}</td>

            <td class="px-6 py-4">
              <div class="relative h-20 w-16 overflow-hidden rounded-lg bg-linear-to-br from-brand-500 to-brand-800">
                @if ($memory->image_url)
                  <img src="{{ $memory->image_url }}" alt="" loading="lazy" onerror="this.remove()"
                    class="absolute inset-0 h-full w-full object-cover">
                @endif
              </div>
            </td>

            <td class="px-6 py-4 font-medium">{{ $memory->caption ?: '—' }}</td>

            <td class="px-6 py-4">
              <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.memories.edit', $memory) }}"
                  class="font-semibold text-brand-600 hover:underline dark:text-brand-400">Edit</a>

                <form method="POST" action="{{ route('admin.memories.destroy', $memory) }}"
                  onsubmit="return confirm(@js($confirmText))">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="font-semibold text-red-600 hover:underline dark:text-red-400">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="px-6 py-10 text-center text-gray-600 dark:text-gray-400">Belum ada foto. Klik "Tambah Foto" untuk menambahkan yang pertama.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>
@endsection
