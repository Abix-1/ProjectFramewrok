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
        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location');
            $table->string('year', 4);
            $table->string('column', 1)->default('a');
            $table->text('image');
            $table->string('aspect', 16)->default('4/5');
            $table->boolean('is_featured')->default(false)->index();
            $table->string('credit')->nullable();
            $table->string('coordinates')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};
