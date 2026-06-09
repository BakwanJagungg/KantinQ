<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'id_profil_customer')) {
                $table->unsignedBigInteger('id_profil_customer')->nullable();
            }
            if (!Schema::hasColumn('orders', 'kode_pesanan')) {
                $table->string('kode_pesanan')->unique()->nullable();
            }
            if (!Schema::hasColumn('orders', 'metode_bayar')) {
                $table->string('metode_bayar')->default('online')->after('kode_pesanan');
            }
            if (!Schema::hasColumn('orders', 'status_midtrans')) {
                $table->string('status_midtrans')->nullable()->after('metode_bayar');
            }
            if (!Schema::hasColumn('orders', 'snap_token')) {
                $table->text('snap_token')->nullable()->after('status_midtrans');
            }
            if (!Schema::hasColumn('orders', 'kode_unik')) {
                $table->string('kode_unik', 6)->nullable()->after('snap_token');
            }
            if (!Schema::hasColumn('orders', 'catatan')) {
                $table->text('catatan')->nullable()->after('kode_unik');
            }
            if (!Schema::hasColumn('orders', 'waktu_pengambilan')) {
                $table->timestamp('waktu_pengambilan')->nullable()->after('catatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};