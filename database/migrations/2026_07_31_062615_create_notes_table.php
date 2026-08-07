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
        Schema::create('notes', function (Blueprint $table) {

            $table->id();

            // User yang memiliki nota
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Informasi nota
            $table->string('kategori');
            $table->string('nama_toko')->nullable();
            $table->decimal('subtotal', 15, 2);

            // Metode pembayaran
            $table->enum('metode_pembayaran', [
                'Tunai',
                'QRIS',
                'Debit',
                'Kredit',
                'Transfer'
            ])->nullable();

            // Catatan tambahan
            $table->text('catatan')->nullable();

            // Foto nota
            $table->string('foto')->nullable();

            // Tanggal nota
            $table->date('tanggal_nota');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};