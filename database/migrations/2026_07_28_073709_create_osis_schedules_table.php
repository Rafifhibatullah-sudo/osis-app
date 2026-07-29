<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('osis_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('member_name'); 
            $table->string('task_name');   
            $table->string('day');        
            $table->time('start_time');    // Jam Mulai
            $table->time('end_time');      // Jam Selesai
            $table->string('location')->default('Ruang OSIS'); // Lokasi Piket
            $table->text('notes')->nullable(); // Catatan Tambahan (Opsional)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('osis_schedules');
    }
};