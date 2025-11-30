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
        Schema::create('subcells', function (Blueprint $table) {
            $table->id();
            $table->integer('cluster')->unsigned();
            $table->integer('subcell')->unsigned();
            $table->string('cellname', 100);
            $table->string('place', 200)->nullable();
            $table->integer('startupcompleted')->default(0);

            // Indexes
            $table->unique('subcell');
            $table->unique('cellname');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subcells');
    }
};
