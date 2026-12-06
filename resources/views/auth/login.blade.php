@extends('layouts.app')

@section('title', 'Login Admin | Portfolio Satrio')

@section('content')
<main class="flex min-h-screen items-center justify-center px-4 pt-24 pb-16 sm:px-6">
  <div class="w-full max-w-md">

    <div class="mb-8 text-center">
      <p class="text-sm font-semibold uppercase tracking-widest text-brand-600 dark:text-brand-400">Area Admin</p>
      <h1 class="mt-2 text-3xl font-bold tracking-tight">Masuk ke Dashboard</h1>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}"
      class="space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 dark:border-gray-800 dark:bg-gray-900">
      @csrf

      <div>
        <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
          class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 placeholder-gray-400 transition focus:outline-none focus:ring-2 focus:ring-brand-400/40 dark:bg-gray-950 dark:text-gray-100 dark:placeholder-gray-500 @error('email') border-red-500 @else border-gray-300 focus:border-brand-500 dark:border-gray-700 @enderror">
        @error('email')
          <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password"
          class="w-full rounded-lg border bg-white px-4 py-2.5 text-gray-900 transition focus:outline-none focus:ring-2 focus:ring-brand-400/40 dark:bg-gray-950 dark:text-gray-100 @error('password') border-red-500 @else border-gray-300 focus:border-brand-500 dark:border-gray-700 @enderror">
        @error('password')
          <p class="mt-1.5 text-sm text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
        @enderror
      </div>

      <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-400">
        Ingat saya di perangkat ini
      </label>

      <button type="submit"
        class="w-full rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg shadow-brand-600/30 transition hover:-translate-y-0.5 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
        Masuk
      </button>
    </form>

    <p class="mt-6 text-center text-sm">
      <a href="{{ route('home') }}" class="text-gray-600 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400">&larr; Kembali ke beranda</a>
    </p>

  </div>
</main>
@endsection