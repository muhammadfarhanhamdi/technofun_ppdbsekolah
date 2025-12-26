@extends('layouts.app')

@section('title', 'Detail Pendaftaran - SekolahApp')

@section('content')
<div class="max-w-4xl mx-auto px-6 sm:px-12 lg:px-16 py-12">
    <div class="mb-8">
        <a href="/daftar-pendaftaran" class="text-green-600 hover:text-green-700 font-medium mb-4 inline-block">
            ← Kembali ke Daftar
        </a>
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Detail Pendaftaran</h1>
        <p class="text-gray-600">Lihat dan edit informasi pendaftaran Anda</p>
    </div>

    <!-- Status Card -->
    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-green-100 text-sm">Status Pendaftaran</p>
                <p class="text-2xl font-bold">
                    @if($registration->status === 'pending')
                        ⏳ Pending
                    @elseif($registration->status === 'approved')
                        ✓ Disetujui
                    @else
                        ✗ Ditolak
                    @endif
                </p>
            </div>
            <div>
                <p class="text-green-100 text-sm">Tanggal Daftar</p>
                <p class="text-2xl font-bold">{{ $registration->created_at->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-green-100 text-sm">Catatan Admin</p>
                <p class="text-lg font-semibold">{{ $registration->catatan_admin ?? '—' }}</p>
            </div>
        </div>
    </div>

    <!-- Form Edit -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Data Pendaftaran</h2>

        <form method="POST" action="/pendaftaran/{{ $registration->id }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $registration->nama_lengkap) }}" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('nama_lengkap') border-red-500 @enderror">
                    @error('nama_lengkap')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $registration->email) }}" required readonly
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 bg-gray-50 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No. HP -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP <span class="text-red-500">*</span></label>
                    <input type="tel" name="no_hp" value="{{ old('no_hp', $registration->no_hp) }}" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('no_hp') border-red-500 @enderror">
                    @error('no_hp')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenjang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenjang <span class="text-red-500">*</span></label>
                    <select name="jenjang" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('jenjang') border-red-500 @enderror">
                        <option value="">Pilih Jenjang</option>
                        <option value="SD" {{ old('jenjang', $registration->jenjang) === 'SD' ? 'selected' : '' }}>SD</option>
                        <option value="SMP" {{ old('jenjang', $registration->jenjang) === 'SMP' ? 'selected' : '' }}>SMP</option>
                        <option value="SMA" {{ old('jenjang', $registration->jenjang) === 'SMA' ? 'selected' : '' }}>SMA</option>
                    </select>
                    @error('jenjang')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kelas Tujuan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas Tujuan</label>
                    <input type="text" name="kelas_tujuan" value="{{ old('kelas_tujuan', $registration->kelas_tujuan) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- Nama Orang Tua -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Orang Tua/Wali</label>
                    <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua', $registration->nama_orang_tua) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <!-- Alamat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                <textarea name="alamat" rows="3" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 @error('alamat') border-red-500 @enderror">{{ old('alamat', $registration->alamat) }}</textarea>
                @error('alamat')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan Tambahan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                <textarea name="catatan_tambahan" rows="3"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('catatan_tambahan', $registration->catatan_tambahan) }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-4">
                <a href="/daftar-pendaftaran" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-green-700 text-white rounded-lg hover:bg-green-600 font-medium transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Delete Registration -->
    <div class="mt-8 p-6 bg-red-50 rounded-lg border-l-4 border-red-500">
        <h3 class="text-lg font-semibold text-red-900 mb-2">⚠️ Hapus Pendaftaran</h3>
        <p class="text-red-700 mb-4">Tindakan ini tidak dapat dibatalkan. Pendaftaran yang dihapus tidak dapat dipulihkan.</p>
        <form method="POST" action="/pendaftaran/{{ $registration->id }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pendaftaran ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium transition">
                Hapus Pendaftaran
            </button>
        </form>
    </div>
</div>
@endsection
