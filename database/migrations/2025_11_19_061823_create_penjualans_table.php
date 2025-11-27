<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->date('tanggal_penjualan');
            $table->string('gambar')->nullable();
            $table->integer('jumlah')->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('diskon', 5, 2)->default(0); // dalam persen
            $table->decimal('total_setelah_diskon', 12, 2)->default(0);
            $table->enum('status', ['Belum Bayar', 'Sudah Bayar'])->default('Belum Bayar');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penjualans');
    }
};
