@extends('layouts.admin')

@section('title', 'Edit Project')
@section('heading', 'Edit Project')

@section('content')
<div class="mx-auto max-w-3xl">
  @include('admin.projects._form', [
    'action' => route('admin.projects.update', $project),
    'method' => 'PUT',
    'project' => $project,
    'submitLabel' => 'Simpan Perubahan',
  ])
</div>
@endsection