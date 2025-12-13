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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->string('nama');
            $table->string('email');
            $table->string('nomor');
            $table->date('tanggal');
            $table->time('jam');
            $table->foreignId('idproduk')->constrained('produks', 'idproduk')->onDelete('cascade');
            $table->foreignId('idkategori')->constrained('kategoris', 'idkategori')->onDelete('cascade');
            $table->integer('jumlah')->default(1);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('note')->nullable();
            $table->string('status')->default('pending');
            $table->string('snap_token')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
