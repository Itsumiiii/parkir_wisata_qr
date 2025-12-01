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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 20)->unique();
            $table->string('qr_code_path', 255)->nullable();
            $table->unsignedBigInteger('jenis_tiket_id');
            $table->unsignedBigInteger('user_masuk_id');
            $table->unsignedBigInteger('user_keluar_id')->nullable();
            $table->enum('loket', ['A', 'B']);
            $table->decimal('harga', 10, 2);
            $table->timestamp('tanggal_masuk');
            $table->timestamp('tanggal_keluar')->nullable();
            $table->enum('status', ['aktif', 'keluar', 'expired'])->default('aktif');
            $table->string('plat_nomor', 20)->nullable();
            $table->string('nama_pengunjung', 100)->nullable();
            $table->integer('jumlah_pengunjung')->default(1);
            $table->decimal('denda', 10, 2)->default(0);
            $table->decimal('total_bayar', 10, 2);
            $table->boolean('is_warga_lokal')->default(false);
            $table->decimal('harga_manual', 10, 2)->nullable();
            $table->timestamps();
            
            $table->foreign('jenis_tiket_id')->references('id')->on('jenis_tiket')->onDelete('restrict');
            $table->foreign('user_masuk_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('user_keluar_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};