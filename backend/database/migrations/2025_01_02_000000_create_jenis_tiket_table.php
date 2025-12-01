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
        Schema::create('jenis_tiket', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jenis', 50);
            $table->decimal('harga', 10, 2);
            $table->enum('loket', ['A', 'B']); // A=Parkir, B=Wisata
            $table->integer('durasi_jam')->nullable(); // Durasi parkir (jam)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_tiket');
    }
};