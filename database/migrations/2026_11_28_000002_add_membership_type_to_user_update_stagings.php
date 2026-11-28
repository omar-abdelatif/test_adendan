<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Members may ask from the app to change their membership type too. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_update_stagings', function (Blueprint $table) {
            $table->string('membership_type', 50)->nullable()->after('job_title');
        });
    }

    public function down(): void
    {
        Schema::table('user_update_stagings', function (Blueprint $table) {
            $table->dropColumn('membership_type');
        });
    }
};
