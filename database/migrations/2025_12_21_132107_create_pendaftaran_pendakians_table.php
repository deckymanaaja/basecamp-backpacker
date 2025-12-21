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
        Schema::create('pendaftaran_pendakian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Ketua
            $table->string('nama_ketua');
            $table->integer('umur_ketua');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('kontak');
            $table->string('kontak_darurat');
            $table->string('jenis_identitas');

            // Jadwal
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            // Dokumen
            $table->string('file_identitas');
            $table->string('surat_sehat');

            // Status admin
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_pendakians');
    }
};
