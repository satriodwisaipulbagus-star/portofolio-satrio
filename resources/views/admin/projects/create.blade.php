@extends('layouts.admin')

@section('title', 'Tambah Project')
@section('heading', 'Tambah Project')

@section('content')
<div class="mx-auto max-w-3xl">
  @include('admin.projects._form', [
    'action' => route('admin.projects.store'),
    'submitLabel' => 'Simpan Project',
  ])
</div>
@endsection