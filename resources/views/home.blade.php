@extends('layouts.app')

@section('title', 'Portfolio Satrio')

@section('content')
<main>
  @include('sections.hero')


  @include('sections.about')
  @include('sections.skills')
  @include('sections.portfolio-stage')
  @include('sections.projects')
  @include('sections.memories')
  @include('sections.contact')
</main>
@endsection
