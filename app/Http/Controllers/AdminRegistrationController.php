<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Illuminate\Support\Facades\Auth;

class AdminRegistrationController extends Controller
{
    public function downloadFiles(Registration $registration)
    {
        // Cek apakah user adalah admin
        if (!Auth::user() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        // Siapkan array file yang akan di-zip
        $files = [];
        $fileNames = [
            'foto_siswa' => 'Foto Siswa',
            'akta_kelahiran' => 'Akta Kelahiran',
            'kartu_keluarga' => 'Kartu Keluarga',
            'ijazah_terakhir' => 'Ijazah Terakhir',
        ];

        // Kumpulkan file yang ada
        foreach ($fileNames as $field => $label) {
            if ($registration->$field && Storage::disk('public')->exists($registration->$field)) {
                $files[$field] = [
                    'path' => Storage::disk('public')->path($registration->$field),
                    'label' => $label,
                    'file' => $registration->$field,
                ];
            }
        }

        // Jika tidak ada file, redirect kembali
        if (empty($files)) {
            return redirect()->back()->with('error', 'Tidak ada berkas untuk diunduh');
        }

        // Buat ZIP file
        $zipPath = storage_path('app/temp/' . uniqid() . '.zip');
        
        // Pastikan direktori temp ada
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0777, true);
        }

        $zip = new ZipArchive();
        
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat file ZIP');
        }

        // Tambahkan file ke ZIP
        foreach ($files as $field => $fileInfo) {
            $fileExt = pathinfo($fileInfo['file'], PATHINFO_EXTENSION);
            $fileName = $fileInfo['label'] . '.' . $fileExt;
            $zip->addFile($fileInfo['path'], $fileName);
        }

        // Tambahkan file ringkasan data
        $summary = $this->generateSummary($registration);
        $zip->addFromString('DATA_PENDAFTARAN.txt', $summary);

        $zip->close();

        // Download file
        return response()->download(
            $zipPath,
            'Berkas_Pendaftaran_' . sanitizeFileName($registration->nama_lengkap) . '_' . date('Ymd') . '.zip'
        )->deleteFileAfterSend(true);
    }

    private function generateSummary(Registration $registration): string
    {
        $summary = "═════════════════════════════════════════════════════════════\n";
        $summary .= "          RINGKASAN DATA PENDAFTARAN SISWA BARU\n";
        $summary .= "═════════════════════════════════════════════════════════════\n\n";

        $summary .= "📋 DATA CALON SISWA\n";
        $summary .= "─────────────────────────────────────────────────────────────\n";
        $summary .= "Nama Lengkap         : {$registration->nama_lengkap}\n";
        $summary .= "Tempat Lahir         : {$registration->tempat_lahir}\n";
        $summary .= "Tanggal Lahir        : {$registration->tanggal_lahir}\n";
        $summary .= "Jenis Kelamin        : {$registration->jenis_kelamin}\n";
        $summary .= "Agama                : {$registration->agama}\n";
        $summary .= "NIK                  : {$registration->nik}\n";
        $summary .= "Email                : {$registration->email}\n";
        $summary .= "No. HP Siswa         : {$registration->no_hp}\n";
        $summary .= "Alamat               : {$registration->alamat}\n\n";

        $summary .= "👨‍👩‍👧‍👦 DATA ORANG TUA/WALI\n";
        $summary .= "─────────────────────────────────────────────────────────────\n";
        $summary .= "Nama Ayah            : {$registration->nama_ayah}\n";
        $summary .= "Pekerjaan Ayah       : {$registration->pekerjaan_ayah}\n";
        $summary .= "Nama Ibu             : {$registration->nama_ibu}\n";
        $summary .= "Pekerjaan Ibu        : {$registration->pekerjaan_ibu}\n";
        $summary .= "No. HP Orang Tua     : {$registration->no_hp_ortu}\n\n";

        $summary .= "🎓 JENJANG & PENDIDIKAN SEBELUMNYA\n";
        $summary .= "─────────────────────────────────────────────────────────────\n";
        $summary .= "Jenjang yang Dituju  : {$registration->jenjang}\n";
        $summary .= "Kelas Tujuan         : {$registration->kelas_tujuan}\n";
        $summary .= "Asal Sekolah         : {$registration->asal_sekolah}\n\n";

        $summary .= "📝 INFORMASI PENDAFTARAN\n";
        $summary .= "─────────────────────────────────────────────────────────────\n";
        $summary .= "Tanggal Pendaftaran  : {$registration->created_at->format('d M Y H:i')}\n";
        $summary .= "Status               : " . ucfirst($registration->status) . "\n";
        $summary .= "Catatan Tambahan     : {$registration->catatan_tambahan}\n";
        $summary .= "Catatan Admin        : {$registration->catatan_admin}\n\n";

        $summary .= "═════════════════════════════════════════════════════════════\n";
        $summary .= "Berkas ini diunduh pada: " . now()->format('d M Y H:i:s') . "\n";
        $summary .= "═════════════════════════════════════════════════════════════\n";

        return $summary;
    }
}

// Helper function
if (!function_exists('sanitizeFileName')) {
    function sanitizeFileName($filename)
    {
        return preg_replace('/[^a-zA-Z0-9_-]/', '_', $filename);
    }
}
