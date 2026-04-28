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
        Schema::create('jurnal_items', function (Blueprint $table) {
            $table->id();
            $table->integer('jurnal_id');
            $table->integer('akun_id');
            $table->decimal('debit',16,2);
            $table->decimal('kredit',16,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurnal_items');
    }
};
