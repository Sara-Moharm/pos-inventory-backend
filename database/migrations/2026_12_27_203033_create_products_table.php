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
             // Each product belongs to one subcategory.
            $table->foreignId('subcategory_id')
                ->constrained()
                ->restrictOnDelete();
             // The unit used to store all inventory quantities.
            $table->foreignId('base_unit_id')
                ->constrained('units')
                ->restrictOnDelete();
            // Internal product code.
            $table->string('sku')->unique();

            // One optional barcode per product.
            $table->string('barcode')->nullable()->unique();

            $table->string('name');
            $table->text('description')->nullable();

            // One global selling price across all branches.
            $table->decimal('selling_price', 12, 2)->default(0);

            $table->boolean('is_active')->default(true);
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
