@extends('layouts.admin')

@section('title', 'Skills')
@section('heading', 'Skills')

@section('content')
<div class="mx-auto max-w-6xl">

  <div class="flex flex-wrap items-center justify-between gap-4">
    <p class="text-gray-600 dark:text-gray-400">
      Total <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $skills->count() }}</span> skill.
      Semuanya tampil di bagian Skills halaman publik.
    </p>

    <a href="{{ route('admin.skills.create') }}"
      class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-950">
      + Tambah Skill
    </a>
  </div>

  <div class="mt-6 overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
    <table class="w-full min-w-160 text-left text-sm">
      <thead class="border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500 dark:border-gray-800 dark:text-gray-400">
        <tr>
          <th class="px-6 py-3 font-semibold">Urutan</th>
          <th class="px-6 py-3 font-semibold">Nama</th>
          <th class="px-6 py-3 font-semibold">Kategori</th>
          <th class="px-6 py-3 font-semibold">Level</th>
          <th class="px-6 py-3 text-right font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
        @forelse ($skills as $skill)
          @php $confirmText = 'Hapus skill "' . $skill->name . '"? Tindakan ini tidak bisa dibatalkan.'; @endphp
          <tr>
            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $skill->sort_order }}</td>
            <td class="px-6 py-4 font-semibold">{{ $skill->name }}</td>
            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $skill->category }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="h-2 w-28 rounded-full bg-gray-200 dark:bg-gray-800">
                  <div class="h-2 rounded-full bg-brand-500" style="width: {{ $skill->level }}%"></div>
                </div>
                <span class="text-gray-600 dark:text-gray-400">{{ $skill->level }}%</span>
              </div>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.skills.edit', $skill) }}"
                  class="font-semibold text-brand-600 hover:underline dark:text-brand-400">Edit</a>

                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}"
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
            <td colspan="5" class="px-6 py-10 text-center text-gray-600 dark:text-gray-400">Belum ada skill. Klik "Tambah Skill" untuk membuat yang pertama.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>
@endsection