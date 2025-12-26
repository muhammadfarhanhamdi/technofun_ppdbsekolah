@extends('layouts.app')

@section('title', 'Beranda - SekolahApp')

@section('content')
<div class="max-w-full mx-auto px-6 sm:px-12 lg:px-16">
	@include('Public.Sections.hero')
	@include('Public.Sections.features')
	@include('Public.Sections.about')
	@include('Public.Sections.programs')
	@include('Public.Sections.testimonials')
	@include('Public.Sections.news')
	@include('Public.Sections.faq')
</div>
@endsection
