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
        Schema::create('monthly_energy', function (Blueprint $table) {
            $table->id();
            $table->float('jan')->default(0);
            $table->float('feb')->default(0);
            $table->float('mar')->default(0);
            $table->float('apr')->default(0);
            $table->float('may')->default(0);
            $table->float('jun')->default(0);
            $table->float('july')->default(0);
            $table->float('aug')->default(0);
            $table->float('sep')->default(0);
            $table->float('oct')->default(0);
            $table->float('nov')->default(0);
            $table->float('dec')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_energy');
    }
};
