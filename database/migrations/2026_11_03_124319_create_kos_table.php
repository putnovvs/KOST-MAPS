<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('kos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('nama_kos');
        $table->enum('tipe_kos', ['putra', 'putri', 'campur']);
        $table->decimal('tarif_sewa', 12, 2);
        $table->text('deskripsi');
        $table->text('aturan_kos')->nullable();
        $table->decimal('latitude', 10, 7);
        $table->decimal('longitude', 10, 7);
        $table->enum('status_kamar', ['Tersedia', 'Penuh'])->default('Tersedia');
        $table->enum('status_verifikasi', ['Pending', 'Approved', 'Rejected'])->default('Pending');
        $table->string('foto')->nullable();
        $table->timestamps();
    });
}
};
