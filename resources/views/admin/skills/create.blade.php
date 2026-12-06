@extends('layouts.admin')

@section('title', 'Tambah Skill')
@section('heading', 'Tambah Skill')

@section('content')
<div class="mx-auto max-w-2xl">
  @include('admin.skills._form', [
    'action' => route('admin.skills.store'),
    'submitLabel' => 'Simpan Skill',
  ])
</div>
@endsection