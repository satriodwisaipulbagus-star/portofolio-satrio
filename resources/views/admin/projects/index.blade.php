@extends('layouts.admin')

@section('title', 'Projects')
@section('heading', 'Projects')

@section('content')
@php $canManage = Route::has('admin.projects.edit'); @endphp

<div class="mx-auto max-w-6xl">

  <div class="flex flex-wrap items-center justify-between gap-4">
    <p class="text-gray-600 dark:text-gray-400">
      Total <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $projects->count() }}</span> proyek,
      <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $projects->where('is_featured', true)->count() }}</span> tampil di beranda.
    </p>

    <a href="{{ route('admin.projects.create') }}"
      class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-950">
      + Tambah Project
    </a>
  </div>

  <div class="mt-6 overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
    <table class="w-full min-w-200 text-left text-sm">
      <thead class="border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500 dark:border-gray-800 dark:text-gray-400">
        <tr>
          <th class="px-6 py-3 font-semibold">Urutan</th>
          <th class="px-6 py-3 font-semibold">Gambar</th>
          <th class="px-6 py-3 font-semibold">Proyek</th>
          <th class="px-6 py-3 font-semibold">Beranda</th>
          <th class="px-6 py-3 font-semibold">Tautan</th>
          @if ($canManage)
            <th class="px-6 py-3 text-right font-semibold">Aksi</th>
          @endif
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
        @forelse ($projects as $project)
          <tr>
            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $project->sort_order }}</td>

            <td class="px-6 py-4">
              <div class="relative h-12 w-20 overflow-hidden rounded-lg bg-linear-to-br from-brand-500 to-brand-800">
                @if ($project->image_url)
                  <img src="{{ $project->image_url }}" alt="" loading="lazy" onerror="this.remove()"
                    class="absolute inset-0 h-full w-full object-cover">
                @endif
              </div>
            </td>

            <td class="px-6 py-4">
              <p class="font-semibold">{{ $project->title }}</p>
              <div class="mt-1.5 flex flex-wrap gap-1.5">
                @foreach ($project->tech ?? [] as $tech)
                  <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ $tech }}</span>
                @endforeach
              </div>
            </td>

            <td class="px-6 py-4">
              @if ($project->is_featured)
                <span class="rounded-full bg-brand-100 px-2.5 py-1 text-xs font-medium text-brand-800 dark:bg-brand-900/40 dark:text-brand-300">Unggulan</span>
              @else
                <span class="text-gray-400 dark:text-gray-600">&mdash;</span>
              @endif
            </td>

            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
              <p>Demo: {{ filled($project->demo_url) ? 'Ada' : '—' }}</p>
              <p>GitHub: {{ filled($project->github_url) ? 'Ada' : '—' }}</p>
            </td>

            @if ($canManage)
              @php $confirmText = 'Hapus proyek "' . $project->title . '" beserta gambarnya? Tindakan ini tidak bisa dibatalkan.'; @endphp
              <td class="px-6 py-4">
                <div class="flex items-center justify-end gap-4">
                  <a href="{{ route('admin.projects.edit', $project) }}"
                    class="font-semibold text-brand-600 hover:underline dark:text-brand-400">Edit</a>

                  <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                    onsubmit="return confirm(@js($confirmText))">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-semibold text-red-600 hover:underline dark:text-red-400">Hapus</button>
                  </form>
                </div>
              </td>
            @endif
          </tr>
        @empty
          <tr>
            <td colspan="{{ $canManage ? 6 : 5 }}" class="px-6 py-10 text-center text-gray-600 dark:text-gray-400">Belum ada proyek. Klik "Tambah Project" untuk membuat yang pertama.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>
@endsection