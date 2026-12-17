<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_event_id')->constrained('kategori_event')->restrictOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('lokasi', 150);
            $table->dateTime('tanggal_event');
            $table->unsignedInteger('harga')->default(0);
            $table->unsignedInteger('kuota');
            $table->enum('status', ['buka', 'tutup'])->default('buka');
            $table->timestamps();

            $table->index('tanggal_event');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event');
    }
};
