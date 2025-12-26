@extends('layouts.app')

@section('title', 'Daftar Pendaftaran Anda - SekolahApp')

@section('content')
<div class="max-w-7xl mx-auto px-6 sm:px-12 lg:px-16 py-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">📋 Pendaftaran Anda</h1>
        <p class="text-gray-600">Kelola dan lihat status semua pendaftaran Anda</p>
    </div>

    @if($registrations->isEmpty())
        <div class="bg-blue-50 rounded-lg p-8 text-center border-2 border-blue-200">
            <svg class="w-16 h-16 text-blue-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-blue-900 mb-2">Belum Ada Pendaftaran</h3>
            <p class="text-blue-700 mb-6">Anda belum melakukan pendaftaran. Mulai daftar sekarang!</p>
            <a href="/pendaftaran" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                ➕ Buat Pendaftaran Baru
            </a>
        </div>
    @else
        <div class="mb-6">
            <a href="/pendaftaran" class="inline-block px-6 py-3 bg-green-700 text-white rounded-lg hover:bg-green-600 font-medium transition">
                ➕ Buat Pendaftaran Baru
            </a>
        </div>

        <!-- Registrations Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nama Lengkap</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Jenjang</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Tgl Daftar</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registrations as $reg)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-900">{{ $reg->nama_lengkap }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $reg->jenjang }}</td>
                            <td class="px-6 py-4">
                                @if($reg->status === 'pending')
                                    <span class="inline-flex px-3 py-1 text-sm font-semibold text-yellow-800 bg-yellow-100 rounded-full">⏳ Pending</span>
                                @elseif($reg->status === 'approved')
                                    <span class="inline-flex px-3 py-1 text-sm font-semibold text-green-800 bg-green-100 rounded-full">✓ Disetujui</span>
                                @else
                                    <span class="inline-flex px-3 py-1 text-sm font-semibold text-red-800 bg-red-100 rounded-full">✗ Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-700">{{ $reg->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="/pendaftaran/{{ $reg->id }}" class="text-blue-600 hover:text-blue-800 font-medium transition">
                                    Lihat Detail →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
