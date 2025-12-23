<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('pengajuan_events', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pengaju');
        $table->string('email_pengaju');
        $table->string('wa_pengaju');
        $table->string('nama_event');
        $table->string('kategori');
        $table->text('deskripsi');
        $table->date('tanggal');
        $table->string('lokasi');
        $table->string('poster')->nullable(); // Opsional
        $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_events');
    }
};
