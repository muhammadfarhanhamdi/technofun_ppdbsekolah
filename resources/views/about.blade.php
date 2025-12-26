@extends('layouts.app')

@section('title', 'Tentang - SekolahApp')

@section('content')
<div class="max-w-full mx-auto px-6 sm:px-12 lg:px-16">
    @include('Public.Sections.about')
    @include('Public.Sections.teachers')
</div>
@endsection
