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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('supplier_type', 20);
            $table->string('phone_number', 20)->unique();
            $table->string('email')->nullable();
            $table->string('tax_number')->nullable()->unique();
            // Address
            $table->string('governorate');
            $table->string('city');
            $table->string('area');
            $table->string('street');
            $table->string('building_number', 50)->nullable();
            $table->string('floor_number', 50)->nullable();
            $table->string('landmark')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
