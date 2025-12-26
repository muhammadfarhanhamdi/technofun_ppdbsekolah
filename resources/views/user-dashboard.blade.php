@extends('layouts.app')

@section('title', 'Dashboard - SekolahApp')

@section('content')
<div class="max-w-7xl mx-auto px-6 sm:px-12 lg:px-16 py-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600">Kelola pendaftaran dan profil Anda di sini</p>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <!-- Profile Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-500 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-medium text-gray-900">Edit Profil</h3>
                    <p class="text-gray-600 text-sm">Perbarui informasi pribadi</p>
                </div>
            </div>
            <a href="/profile" class="mt-4 inline-block text-green-600 hover:text-green-700 font-medium">Buka →</a>
        </div>

        <!-- Registration Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-medium text-gray-900">Pendaftaran</h3>
                    <p class="text-gray-600 text-sm">Daftar sebagai siswa baru</p>
                </div>
            </div>
            <a href="/pendaftaran" class="mt-4 inline-block text-blue-600 hover:text-blue-700 font-medium">Buka →</a>
        </div>

        <!-- Account Card -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-purple-500 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-medium text-gray-900">Akun</h3>
                    <p class="text-gray-600 text-sm">Kelola pengaturan akun</p>
                </div>
            </div>
            <a href="/profile" class="mt-4 inline-block text-purple-600 hover:text-purple-700 font-medium">Buka →</a>
        </div>
    </div>

    <!-- Quick Info Section -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg p-8 text-white">
        <h2 class="text-2xl font-bold mb-4">📋 Informasi Akun</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-green-100">Nama</p>
                <p class="text-xl font-semibold">{{ auth()->user()->name }}</p>
            </div>
            <div>
                <p class="text-green-100">Email</p>
                <p class="text-xl font-semibold">{{ auth()->user()->email }}</p>
            </div>
            <div>
                <p class="text-green-100">Status Verifikasi Email</p>
                <p class="text-xl font-semibold">
                    @if(auth()->user()->email_verified_at)
                        ✓ Terverifikasi
                    @else
                        ⏳ Menunggu Verifikasi
                    @endif
                </p>
            </div>
            <div>
                <p class="text-green-100">Bergabung Sejak</p>
                <p class="text-xl font-semibold">{{ auth()->user()->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Help Section -->
    <div class="mt-12 bg-blue-50 rounded-lg p-6 border-l-4 border-blue-500">
        <h3 class="text-lg font-semibold text-blue-900 mb-2">💡 Butuh Bantuan?</h3>
        <p class="text-blue-700">Jika Anda memiliki pertanyaan tentang pendaftaran atau akun, silakan hubungi kami melalui halaman <a href="/contact" class="font-semibold hover:underline">Kontak</a>.</p>
    </div>
</div>
@endsection
