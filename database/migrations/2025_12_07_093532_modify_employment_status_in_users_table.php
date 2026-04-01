<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change employment_status from ENUM to VARCHAR to support more values
        Schema::table('users', function (Blueprint $table) {
            $table->string('employment_status', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: Reverting to ENUM might cause data loss if new values exist
        Schema::table('users', function (Blueprint $table) {
            $table->enum('employment_status', ['magang', 'staff'])->default('magang')->change();
        });
    }
};
