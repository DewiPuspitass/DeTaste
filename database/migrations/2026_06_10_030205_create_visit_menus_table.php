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
        Schema::create('visit_menus', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('visit_id')->references('id')->on('visits')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('menu_id')->references('id')->on('menus')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUlid('participant_id')->references('id')->on('visit_participants')->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('price')->default(0);
            $table->unsignedInteger('rating')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visit_menus');
    }
};
