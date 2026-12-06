@extends('layouts.admin')

@section('title', 'Edit ' . ucfirst($meta['noun']))
@section('heading', 'Edit ' . ucfirst($meta['noun']))

@section('content')
<div class="mx-auto max-w-3xl">
  @include('admin.credentials._form', [
    'action' => route($meta['route'] . '.update', $item->id),
    'method' => 'PUT',
    'item' => $item,
    'submitLabel' => 'Simpan Perubahan',
  ])
</div>
@endsection
