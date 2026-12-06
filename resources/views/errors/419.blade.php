@extends('layouts.app')

@section('title', 'Sesi Kedaluwarsa | Portfolio Satrio')

@section('content')
  @include('errors._message', [
    'code' => 419,
    'heading' => 'Sesi halaman kedaluwarsa',
    'text' => 'Halaman terlalu lama terbuka. Muat ulang halaman lalu coba lagi.',
  ])
@endsection