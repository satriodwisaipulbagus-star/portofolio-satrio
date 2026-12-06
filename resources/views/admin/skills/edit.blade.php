@extends('layouts.admin')

@section('title', 'Edit Skill')
@section('heading', 'Edit Skill')

@section('content')
<div class="mx-auto max-w-2xl">
  @include('admin.skills._form', [
    'action' => route('admin.skills.update', $skill),
    'method' => 'PUT',
    'skill' => $skill,
    'submitLabel' => 'Simpan Perubahan',
  ])
</div>
@endsection