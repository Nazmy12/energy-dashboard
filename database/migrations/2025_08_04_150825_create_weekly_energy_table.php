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
        Schema::create('weekly_energy', function (Blueprint $table) {
            $table->id();
            $table->float('w1')->default(0);
            $table->float('w2')->default(0);
            $table->float('w3')->default(0);
            $table->float('w4')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_energy');
    }
};
