@extends('layouts.app')

@section('title', 'Semua Proyek | Portfolio Satrio')
@section('description', 'Daftar lengkap proyek Satrio Dwi Saipul Bagus.')
@section('nav_active', 'portfolio')
@section('nav_theme', 'light')

@section('content')
<main class="contour-light min-h-screen bg-gray-50 px-4 pt-36 pb-24 text-gray-900 sm:px-6">
  <div class="mx-auto max-w-6xl">

    <div class="reveal mb-12 text-center">
      <a href="{{ route('home') }}#portfolio-content" class="inline-flex items-center gap-1 text-sm font-semibold text-gray-600 transition hover:text-brand-600">
        &larr; Kembali ke beranda
      </a>
      <h1 class="mt-5 text-4xl font-black tracking-tight sm:text-5xl">Semua Proyek</h1>
      <p class="mx-auto mt-3 max-w-2xl text-gray-600">Kumpulan proyek yang pernah saya kerjakan, dari latihan hingga proyek utuh.</p>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @forelse ($projects as $project)
        <div class="reveal">
          @include('partials.project-card', ['project' => $project, 'number' => $loop->iteration, 'tag' => 'h2'])
        </div>
      @empty
        <p class="col-span-full text-center text-gray-600">Belum ada proyek.</p>
      @endforelse
    </div>

  </div>
</main>
@endsection
