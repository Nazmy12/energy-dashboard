<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('daily_energy', function (Blueprint $table) {
            $table->id();
            $table->float('monday')->default(0);
            $table->float('tuesday')->default(0);
            $table->float('wednesday')->default(0);
            $table->float('thursday')->default(0);
            $table->float('friday')->default(0);
            $table->float('saturday')->default(0);
            $table->float('sunday')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_energy');
    }
};
