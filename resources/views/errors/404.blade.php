@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan | Portfolio Satrio')

@section('content')
  @include('errors._message', [
    'code' => 404,
    'heading' => 'Halaman tidak ditemukan',
    'text' => 'Alamat yang Anda buka tidak ada atau sudah dipindahkan.',
  ])
@endsection