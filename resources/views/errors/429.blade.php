@extends('layouts.app')

@section('title', 'Terlalu Banyak Permintaan | Portfolio Satrio')

@section('content')
  @include('errors._message', [
    'code' => 429,
    'heading' => 'Terlalu banyak permintaan',
    'text' => 'Anda mengirim terlalu banyak permintaan dalam waktu singkat. Coba lagi beberapa menit lagi.',
  ])
@endsection