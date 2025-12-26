@extends('layouts.app')

@section('content')
<!-- NEWS LIST PAGE -->
<div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                📰 Berita & Kegiatan
            </h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Update terbaru seputar kegiatan, prestasi, dan informasi sekolah
            </p>
        </div>

        @if($news->count() > 0)
        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($news as $article)
            <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition group">
                <!-- Featured Image -->
                <div class="relative overflow-hidden h-56 bg-gradient-to-br from-blue-400 to-blue-600">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-400 to-gray-600 text-white text-4xl font-bold">
                            📰
                        </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">Berita</span>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                        {{ $article->published_date->format('d M Y') }}
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition">
                        {{ $article->title }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        {{ $article->excerpt }}
                    </p>
                    <a href="{{ route('news.show', $article->slug) }}" class="text-green-600 font-semibold text-sm hover:text-green-700 inline-flex items-center">
                        Baca Selengkapnya
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $news->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-20">
            <div class="text-6xl mb-4">📰</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Berita</h3>
            <p class="text-gray-600 mb-6">Saat ini belum ada berita yang tersedia.</p>
            <a href="/" class="inline-block px-6 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
                Kembali ke Beranda
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
