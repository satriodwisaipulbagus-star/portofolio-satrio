@extends('layouts.admin')

@section('title', 'Tambah Foto Kenangan')
@section('heading', 'Tambah Foto Kenangan')

@section('content')
<div class="mx-auto max-w-3xl">
  @include('admin.memories._form', [
    'action' => route('admin.memories.store'),
    'submitLabel' => 'Simpan Foto',
  ])
</div>
@endsection
