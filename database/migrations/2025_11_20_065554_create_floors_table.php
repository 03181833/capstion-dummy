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
       Schema::create('floors', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained('projects')->onDelete('cascade'); // Project dropdown
    $table->string('name');
    $table->decimal('gross_area', 10, 2);
    $table->decimal('net_area', 10, 2);
    $table->enum('status', ['pending', 'inprogress', 'complete'])->default('pending');
    $table->string('type'); // office, shop, apartment
    $table->text('description')->nullable();
    $table->string('image')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('floors');
    }
};
