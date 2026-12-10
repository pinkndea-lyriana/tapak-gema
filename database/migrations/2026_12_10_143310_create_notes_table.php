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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->integer('meeting_number'); // Pertemuan ke-1, 2, dst.
            $table->string('title'); // Judul topik materi
            $table->json('key_points'); // Menyimpan 2-3 poin inti dalam format JSON
            $table->enum('understanding_level', ['paham', 'lumayan', 'review'])->default('lumayan');
            $table->boolean('has_task')->default(false); // Status toggle tugas
            $table->string('share_token')->nullable()->unique(); // Token acak untuk bagikan link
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
