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
        Schema::create('perusahaan_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('perusahaan_id');
            $table->integer('default_kas_id')->nullable();
            $table->integer('default_bank_id')->nullable();
            $table->integer('default_modal_akun_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perusahaan_settings');
    }
};
