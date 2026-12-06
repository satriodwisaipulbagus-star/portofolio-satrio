@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('heading', 'Ringkasan')

@section('content')
@php
  $cards = [
    ['label' => 'Total Projects', 'value' => $projectCount, 'note' => $featuredCount . ' tampil di beranda', 'route' => 'admin.projects.index'],
    ['label' => 'Total Skills', 'value' => $skillCount, 'note' => 'Tampil di halaman publik', 'route' => 'admin.skills.index'],
    ['label' => 'Pesan Belum Dibaca', 'value' => $unreadCount, 'note' => 'Dari ' . $totalMessages . ' pesan masuk', 'route' => 'admin.messages.index'],
  ];
@endphp

<div class="mx-auto max-w-6xl">

  <p class="text-gray-600 dark:text-gray-400">
    Selamat datang, <span class="font-semibold text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</span>.
    Berikut ringkasan isi portofolio Anda.
  </p>

  <!-- Kartu ringkasan -->
  <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($cards as $card)
      @php
        $url = Route::has($card['route']) ? route($card['route']) : null;
        $tag = $url ? 'a' : 'div';
      @endphp

      <{{ $tag }} @if ($url) href="{{ $url }}" @endif
        class="block rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 {{ $url ? 'transition hover:-translate-y-1 hover:shadow-md' : '' }}">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $card['label'] }}</p>
        <p class="mt-2 text-4xl font-extrabold text-brand-600 dark:text-brand-400">{{ $card['value'] }}</p>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $card['note'] }}</p>
      </{{ $tag }}>
    @endforeach
  </div>

  <!-- Pesan terbaru -->
  <section class="mt-10 rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
      <h2 class="text-lg font-bold">Pesan Terbaru</h2>
    </div>

    @forelse ($latestMessages as $message)
      <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-4 last:border-b-0 dark:border-gray-800">
        <div class="min-w-0">
          <p class="flex items-center gap-2 font-semibold">
            <span class="truncate">{{ $message->subject }}</span>
            @if (is_null($message->read_at))
              <span class="shrink-0 rounded-full bg-brand-100 px-2 py-0.5 text-xs font-medium text-brand-800 dark:bg-brand-900/40 dark:text-brand-300">Baru</span>
            @endif
          </p>
          <p class="truncate text-sm text-gray-600 dark:text-gray-400">{{ $message->name }} &middot; {{ $message->email }}</p>
        </div>
        <p class="shrink-0 text-xs text-gray-500 dark:text-gray-400">{{ $message->created_at->format('d M Y, H:i') }}</p>
      </div>
    @empty
      <p class="px-6 py-8 text-center text-gray-600 dark:text-gray-400">Belum ada pesan masuk.</p>
    @endforelse
  </section>

</div>
@endsection