<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            // Data Siswa
            $table->string('tempat_lahir')->nullable()->after('nama_lengkap');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('tanggal_lahir');
            $table->string('agama')->nullable()->after('jenis_kelamin');
            $table->string('nik', 16)->nullable()->after('agama');
            
            // Data Orang Tua
            $table->string('nama_ayah')->nullable()->after('nama_orang_tua');
            $table->string('pekerjaan_ayah')->nullable()->after('nama_ayah');
            $table->string('nama_ibu')->nullable()->after('pekerjaan_ayah');
            $table->string('pekerjaan_ibu')->nullable()->after('nama_ibu');
            $table->string('no_hp_ortu')->nullable()->after('pekerjaan_ibu');
            
            // Pendidikan Sebelumnya
            $table->string('asal_sekolah')->nullable()->after('kelas_tujuan');
            
            // Upload Dokumen
            $table->string('foto_siswa')->nullable()->after('catatan_tambahan');
            $table->string('akta_kelahiran')->nullable()->after('foto_siswa');
            $table->string('kartu_keluarga')->nullable()->after('akta_kelahiran');
            $table->string('ijazah_terakhir')->nullable()->after('kartu_keluarga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'nik',
                'nama_ayah',
                'pekerjaan_ayah',
                'nama_ibu',
                'pekerjaan_ibu',
                'no_hp_ortu',
                'asal_sekolah',
                'foto_siswa',
                'akta_kelahiran',
                'kartu_keluarga',
                'ijazah_terakhir',
            ]);
        });
    }
};
