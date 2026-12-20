<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_event_id')->constrained('kategori_events')->cascadeOnDelete();
            $table->foreignId('panitia_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul', 180);
            $table->text('deskripsi')->nullable();
            $table->string('lokasi', 180);
            $table->dateTime('tanggal_event');
            $table->unsignedInteger('kuota')->default(0);
            $table->unsignedInteger('harga')->default(0);
            $table->enum('status', ['draft', 'buka', 'ditutup', 'selesai'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
