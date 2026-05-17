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

            $table->string('order_code')->unique();

            // DATA PEMBELI (guest)
            $table->string('nama');
            $table->string('no_hp');
            $table->text('alamat');

            $table->integer('total_price');

            $table->enum('status', [
                'pending',
                'diproses',
                'dikirim',
                'selesai'
            ])->default('pending');

            $table->enum('payment_status', [
                'belum bayar',
                'sudah bayar'
            ])->default('belum bayar');

            $table->string('payment_proof')->nullable();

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
