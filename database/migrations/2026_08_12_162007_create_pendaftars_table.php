<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('angkatan');
            $table->enum('jurusan', [
                'Teknik Informatika',
                'Sistem Informasi',
                'Manajemen',
                'Sistem Komputer',
                'Bisnis Digital',
                'Kewirausahaan'
            ]);
            $table->string('no_whatsapp');
            $table->enum('divisi', ['Fotografi', 'Video Production', 'Desain Grafis']);
            $table->string('akun_instagram');
            $table->string('link_karya');
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftars');
    }
};
