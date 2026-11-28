<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The online wallet's balance, one row per fund like total_safes and
 * total_banks: money paid through Paymob that has not reached the bank yet.
 * It starts at zero; earlier online payments moved no balance.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('total_onlines', function (Blueprint $table) {
            $table->id();
            $table->string('fund', 20)->default('general')->index();
            $table->bigInteger('amount')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('total_onlines');
    }
};
