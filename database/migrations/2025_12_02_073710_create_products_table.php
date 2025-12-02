<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['installment', 'rental']);
            
            // Installment fields
            $table->decimal('dp_percentage', 5, 2)->nullable();
            $table->decimal('possession_percentage', 5, 2)->nullable();
            $table->integer('no_of_installments')->nullable();
            $table->string('installment_plan')->nullable();
            
            // Rental fields
            $table->decimal('max_rental_percentage', 5, 2)->nullable();
            $table->decimal('min_rental_percentage', 5, 2)->nullable();
            
            $table->date('expiry_date')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
