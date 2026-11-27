<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            
            $table->string('image_before')->nullable();
            $table->string('image_after')->nullable();
            
            $table->string('image_sparepart')->nullable(); // Foto Bon/Alat
            $table->text('technician_note')->nullable();   // Catatan Pengerjaan

            // --- TAMBAHAN BARU (TRACKING) ---
            $table->string('image_start_work')->nullable(); // Foto bukti teknisi mulai kerja
            $table->timestamp('started_at')->nullable();    // Jam mulai
            $table->timestamp('finished_at')->nullable();   // Jam selesai

            // Database/migrations/xxxx_create_tickets_table.php
            $table->enum('status', ['pending', 'open', 'in_progress', 'waiting_approval', 'approval', 'rejected'])->default('pending');
            
            // --- BAGIAN INI SUDAH DIPERBAIKI ---
            // Dari 'reporter_id' diganti jadi 'user_id' agar sinkron dengan Controller
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->foreignId('technician_id')->nullable()->constrained('users');
            $table->text('supervisor_note')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};