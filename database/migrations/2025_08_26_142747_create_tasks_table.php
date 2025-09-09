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
        $table->string('title'); // nama task
        $table->text('description')->nullable(); // deskripsi task
        $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending'); 
        $table->unsignedBigInteger('project_id'); // relasi ke project
        $table->unsignedBigInteger('user_id'); // relasi ke user yang ditugaskan
        $table->timestamps();

        $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('tasks');
}

};
