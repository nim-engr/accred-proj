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
        Schema::create('folder_metadata', function (Blueprint $table) {
            $table->id();
            $table->foreignId('folder_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('area')->nullable();       // e.g., Area I
            $table->string('parameter')->nullable();  // e.g., Faculty
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('folder_metadata');
    }
};
