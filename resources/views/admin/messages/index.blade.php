@extends('layouts.admin')

@section('title', 'Pesan')
@section('heading', 'Pesan')

@section('content')
<div class="mx-auto max-w-6xl">

  <!-- Filter -->
  <div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.messages.index') }}"
      class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ $filter === 'all' ? 'bg-brand-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800' }}">
      Semua ({{ $totalCount }})
    </a>
    <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}"
      class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ $filter === 'unread' ? 'bg-brand-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800' }}">
      Belum dibaca ({{ $unreadCount }})
    </a>
  </div>

  <div class="mt-6 overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
    <table class="w-full min-w-200 text-left text-sm">
      <thead class="border-b border-gray-200 text-xs uppercase tracking-wide text-gray-500 dark:border-gray-800 dark:text-gray-400">
        <tr>
          <th class="px-6 py-3 font-semibold">Pengirim</th>
          <th class="px-6 py-3 font-semibold">Subjek</th>
          <th class="px-6 py-3 font-semibold">Diterima</th>
          <th class="px-6 py-3 text-right font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
        @forelse ($messages as $message)
          @php
            $unread = is_null($message->read_at);
            $confirmText = 'Hapus pesan dari "' . $message->name . '"? Tindakan ini tidak bisa dibatalkan.';
          @endphp
          <tr>
            <td class="px-6 py-4">
              <p class="{{ $unread ? 'font-bold' : 'font-medium' }}">{{ $message->name }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">{{ $message->email }}</p>
            </td>

            <td class="px-6 py-4">
              <a href="{{ route('admin.messages.show', $message) }}"
                class="flex items-center gap-2 hover:text-brand-600 dark:hover:text-brand-400 {{ $unread ? 'font-bold' : 'text-gray-600 dark:text-gray-400' }}">
                <span class="max-w-xs truncate">{{ $message->subject }}</span>
                @if ($unread)
                  <span class="shrink-0 rounded-full bg-brand-100 px-2 py-0.5 text-xs font-medium text-brand-800 dark:bg-brand-900/40 dark:text-brand-300">Baru</span>
                @endif
              </a>
            </td>

            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $message->created_at->format('d M Y, H:i') }}</td>

            <td class="px-6 py-4">
              <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.messages.show', $message) }}"
                  class="font-semibold text-brand-600 hover:underline dark:text-brand-400">Baca</a>

                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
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
            <td colspan="4" class="px-6 py-10 text-center text-gray-600 dark:text-gray-400">
              {{ $filter === 'unread' ? 'Tidak ada pesan yang belum dibaca.' : 'Belum ada pesan masuk.' }}
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $messages->links() }}
  </div>

</div>
@endsection