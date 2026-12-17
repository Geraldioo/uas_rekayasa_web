<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('event')->restrictOnDelete();
            $table->foreignId('peserta_id')->constrained('peserta')->cascadeOnDelete();
            $table->string('kode_tiket', 30)->unique();
            $table->enum('status', ['menunggu', 'terkonfirmasi', 'batal'])->default('menunggu');
            $table->timestamps();

            $table->unique(['event_id', 'peserta_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
