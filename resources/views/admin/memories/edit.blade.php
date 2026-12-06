@extends('layouts.admin')

@section('title', 'Edit Foto Kenangan')
@section('heading', 'Edit Foto Kenangan')

@section('content')
<div class="mx-auto max-w-3xl">
  @include('admin.memories._form', [
    'action' => route('admin.memories.update', $memory),
    'method' => 'PUT',
    'memory' => $memory,
    'submitLabel' => 'Simpan Perubahan',
  ])
</div>
@endsection
