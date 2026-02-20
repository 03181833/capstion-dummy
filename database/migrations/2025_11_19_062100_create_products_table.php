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
        Schema::create('products', function (Blueprint $table) {
            $table->id();    
            $table->string('name')->nullable();
            $table->double('gross_area')->nullable();
            $table->double('net_area')->nullable();
            $table->double('lat')->nullable();
            $table->double('lng')->nullable();
            $table->string('type')->nullable();
            $table->string('desc')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
