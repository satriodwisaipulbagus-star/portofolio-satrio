@extends('layouts.admin')

@section('title', 'Baca Pesan')
@section('heading', 'Baca Pesan')

@section('content')
@php $confirmText = 'Hapus pesan dari "' . $message->name . '"? Tindakan ini tidak bisa dibatalkan.'; @endphp

<div class="mx-auto max-w-3xl">

  <a href="{{ route('admin.messages.index') }}"
    class="inline-flex items-center gap-1 text-sm font-medium text-gray-600 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400">
    &larr; Kembali ke daftar pesan
  </a>

  <article class="mt-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 dark:border-gray-800 dark:bg-gray-900">

    <h2 class="text-xl font-bold break-words">{{ $message->subject }}</h2>

    <dl class="mt-4 space-y-1 text-sm">
      <div class="flex flex-wrap gap-x-2">
        <dt class="text-gray-500 dark:text-gray-400">Dari:</dt>
        <dd class="font-medium break-words">{{ $message->name }}</dd>
      </div>
      <div class="flex flex-wrap gap-x-2">
        <dt class="text-gray-500 dark:text-gray-400">Email:</dt>
        <dd class="font-medium break-all">{{ $message->email }}</dd>
      </div>
      <div class="flex flex-wrap gap-x-2">
        <dt class="text-gray-500 dark:text-gray-400">Diterima:</dt>
        <dd class="font-medium">{{ $message->created_at->format('d M Y, H:i') }}</dd>
      </div>
    </dl>

    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-800">
      <div class="leading-relaxed break-words whitespace-pre-line text-gray-800 dark:text-gray-200">{{ $message->message }}</div>
    </div>

    <div class="mt-8 flex flex-wrap items-center gap-3">
      <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
        class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
        Balas lewat email
      </a>

      <form method="POST" action="{{ route('admin.messages.unread', $message) }}">
        @csrf
        @method('PATCH')
        <button type="submit"
          class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-800 transition hover:border-brand-500 hover:text-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-400 dark:border-gray-700 dark:text-gray-200 dark:hover:border-brand-400 dark:hover:text-brand-400">
          Tandai belum dibaca
        </button>
      </form>

      <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
        onsubmit="return confirm(@js($confirmText))">
        @csrf
        @method('DELETE')
        <button type="submit"
          class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-400 dark:border-gray-700 dark:text-red-400 dark:hover:border-red-400">
          Hapus
        </button>
      </form>
    </div>

  </article>
</div>
@endsection
