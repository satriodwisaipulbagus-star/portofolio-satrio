@extends('layouts.admin')

@section('title', 'Tambah ' . ucfirst($meta['noun']))
@section('heading', 'Tambah ' . ucfirst($meta['noun']))

@section('content')
<div class="mx-auto max-w-3xl">
  @include('admin.credentials._form', [
    'action' => route($meta['route'] . '.store'),
    'submitLabel' => 'Simpan ' . ucfirst($meta['noun']),
  ])
</div>
@endsection
