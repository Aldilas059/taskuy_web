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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            // Menyambungkan tugas dengan user yang sedang login
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Kolom-kolom tugas dari aplikasi Taskuy
            $table->string('mata_kuliah');
            $table->string('jenis_tugas');
            $table->text('deskripsi');
            $table->dateTime('deadline');
            $table->boolean('is_selesai')->default(false); // Default: belum selesai
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
