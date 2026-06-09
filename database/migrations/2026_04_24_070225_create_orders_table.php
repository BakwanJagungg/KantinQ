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
        $table->string('kode_pesanan')->unique(); 
        $table->foreignId('id_profil_customer')->constrained('profil_customers')->onDelete('cascade');
        $table->foreignId('id_seller')->constrained('seller')->onDelete('cascade');
        $table->integer('total_amount');
        $table->text('catatan')->nullable();

        $table->enum('status', [
            'baru', 'diproses', 'siap_diambil', 'selesai', 'dibatalkan', 
            'menunggu_pembayaran', 'menunggu_verifikasi', 'lunas'
        ])->default('baru');

        $table->string('status_midtrans')->default('pending');
        $table->string('snap_token')->nullable();

        $table->string('kode_unik', 6)->nullable();
        $table->timestamp('waktu_pengambilan')->nullable(); 
        $table->timestamp('processed_at')->nullable();
        $table->timestamp('ready_at')->nullable();
        $table->timestamp('completed_at')->nullable();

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