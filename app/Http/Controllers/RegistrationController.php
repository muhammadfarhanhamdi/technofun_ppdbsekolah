<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // Daftar semua pendaftaran user
    public function index()
    {
        $registrations = Registration::where('email', auth()->user()->email)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('registrations-list', [
            'registrations' => $registrations
        ]);
    }

    // Form buat pendaftaran baru
    public function create()
    {
        return view('registration', [
            'user' => auth()->user()
        ]);
    }

    // Store pendaftaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'no_hp_ortu' => 'required|string|max:20',
            'jenjang' => 'required|in:SD,SMP,SMA',
            'kelas_tujuan' => 'required|string|max:255',
            'asal_sekolah' => 'required|string|max:255',
            'catatan_tambahan' => 'nullable|string',
            'foto_siswa' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'akta_kelahiran' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'kartu_keluarga' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'ijazah_terakhir' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Handle file uploads
        if ($request->hasFile('foto_siswa')) {
            $validated['foto_siswa'] = $request->file('foto_siswa')->store('registrations/foto', 'public');
        }
        
        if ($request->hasFile('akta_kelahiran')) {
            $validated['akta_kelahiran'] = $request->file('akta_kelahiran')->store('registrations/akta', 'public');
        }
        
        if ($request->hasFile('kartu_keluarga')) {
            $validated['kartu_keluarga'] = $request->file('kartu_keluarga')->store('registrations/kk', 'public');
        }
        
        if ($request->hasFile('ijazah_terakhir')) {
            $validated['ijazah_terakhir'] = $request->file('ijazah_terakhir')->store('registrations/ijazah', 'public');
        }

        // Tetap simpan nama_orang_tua untuk backward compatibility
        $validated['nama_orang_tua'] = $validated['nama_ayah'];

        Registration::create($validated);

        return redirect('/daftar-pendaftaran')
            ->with('success', 'Pendaftaran berhasil! Kami akan menghubungi Anda segera.');
    }

    // Show detail pendaftaran
    public function show($id)
    {
        $registration = Registration::findOrFail($id);
        
        // Cek apakah user adalah pemilik pendaftaran
        if ($registration->email !== auth()->user()->email) {
            abort(403, 'Anda tidak memiliki akses ke pendaftaran ini.');
        }
        
        return view('registrations-detail', [
            'registration' => $registration
        ]);
    }

    // Update pendaftaran
    public function update(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);
        
        // Cek ownership
        if ($registration->email !== auth()->user()->email) {
            abort(403, 'Anda tidak memiliki akses ke pendaftaran ini.');
        }
        
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'no_hp_ortu' => 'required|string|max:20',
            'jenjang' => 'required|in:SD,SMP,SMA',
            'kelas_tujuan' => 'required|string|max:255',
            'asal_sekolah' => 'required|string|max:255',
            'catatan_tambahan' => 'nullable|string',
            'foto_siswa' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'akta_kelahiran' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'kartu_keluarga' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'ijazah_terakhir' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Handle file uploads (jika ada file baru)
        if ($request->hasFile('foto_siswa')) {
            // Hapus file lama jika ada
            if ($registration->foto_siswa && \Storage::disk('public')->exists($registration->foto_siswa)) {
                \Storage::disk('public')->delete($registration->foto_siswa);
            }
            $validated['foto_siswa'] = $request->file('foto_siswa')->store('registrations/foto', 'public');
        }
        
        if ($request->hasFile('akta_kelahiran')) {
            if ($registration->akta_kelahiran && \Storage::disk('public')->exists($registration->akta_kelahiran)) {
                \Storage::disk('public')->delete($registration->akta_kelahiran);
            }
            $validated['akta_kelahiran'] = $request->file('akta_kelahiran')->store('registrations/akta', 'public');
        }
        
        if ($request->hasFile('kartu_keluarga')) {
            if ($registration->kartu_keluarga && \Storage::disk('public')->exists($registration->kartu_keluarga)) {
                \Storage::disk('public')->delete($registration->kartu_keluarga);
            }
            $validated['kartu_keluarga'] = $request->file('kartu_keluarga')->store('registrations/kk', 'public');
        }
        
        if ($request->hasFile('ijazah_terakhir')) {
            if ($registration->ijazah_terakhir && \Storage::disk('public')->exists($registration->ijazah_terakhir)) {
                \Storage::disk('public')->delete($registration->ijazah_terakhir);
            }
            $validated['ijazah_terakhir'] = $request->file('ijazah_terakhir')->store('registrations/ijazah', 'public');
        }

        // Update nama_orang_tua untuk backward compatibility
        $validated['nama_orang_tua'] = $validated['nama_ayah'];
        
        $registration->update($validated);
        
        return redirect("/pendaftaran/{$id}")
            ->with('success', 'Pendaftaran berhasil diperbarui!');
    }

    // Delete pendaftaran
    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);
        
        // Cek ownership
        if ($registration->email !== auth()->user()->email) {
            abort(403, 'Anda tidak memiliki akses ke pendaftaran ini.');
        }
        
        // Hapus semua file yang terkait
        if ($registration->foto_siswa && \Storage::disk('public')->exists($registration->foto_siswa)) {
            \Storage::disk('public')->delete($registration->foto_siswa);
        }
        
        if ($registration->akta_kelahiran && \Storage::disk('public')->exists($registration->akta_kelahiran)) {
            \Storage::disk('public')->delete($registration->akta_kelahiran);
        }
        
        if ($registration->kartu_keluarga && \Storage::disk('public')->exists($registration->kartu_keluarga)) {
            \Storage::disk('public')->delete($registration->kartu_keluarga);
        }
        
        if ($registration->ijazah_terakhir && \Storage::disk('public')->exists($registration->ijazah_terakhir)) {
            \Storage::disk('public')->delete($registration->ijazah_terakhir);
        }
        
        $registration->delete();
        
        return redirect('/daftar-pendaftaran')
            ->with('success', 'Pendaftaran berhasil dihapus.');
    }
}
