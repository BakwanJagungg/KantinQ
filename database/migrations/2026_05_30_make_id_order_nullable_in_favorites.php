<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            // Lepas foreign key dulu sebelum alter kolom
            $table->dropForeign(['id_order']);
            $table->unsignedBigInteger('id_order')->nullable()->change();
            $table->foreign('id_order')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            $table->dropForeign(['id_order']);
            $table->unsignedBigInteger('id_order')->nullable(false)->change();
            $table->foreign('id_order')->references('id')->on('orders')->onDelete('cascade');
        });
    }
};
