<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('birth_date')->nullable()->after('email');
            $table->string('campus')->nullable()->after('birth_date'); // Asal kampus
            $table->enum('employment_status', ['magang', 'staff'])->default('magang')->after('campus');
            $table->string('phone')->nullable()->after('employment_status');
            $table->text('bio')->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('bio');
            $table->string('department')->nullable()->after('avatar'); // Divisi/Department
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'birth_date',
                'campus',
                'employment_status',
                'phone',
                'bio',
                'avatar',
                'department',
            ]);
        });
    }
};
