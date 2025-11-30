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
        Schema::create('walks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('subcell_id');
            $table->string('lead', 100);
            $table->datetime('slot');
            $table->string('grouplink', 2083);
            $table->enum('status', ['COMPLETED', 'MISSED', 'PENDING', 'REJECTED', 'FORWARDED'])->default('PENDING');

            // Indexes
            $table->unique(['lead', 'slot']);
            $table->index('subcell_id');

            // Foreign Key
            $table->foreign('subcell_id')->references('id')->on('subcells')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('walks');
    }
};
