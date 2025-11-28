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
        // Index last name as that's always present but could also add other indexes depending on required search criteria

        Schema::create('homeowners', function (Blueprint $table) {
            $table->id();
            $table->char('title', 4);
            $table->char('initial')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeowners');
    }
};
