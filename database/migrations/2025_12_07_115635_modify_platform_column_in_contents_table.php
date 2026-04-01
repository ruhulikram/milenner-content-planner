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
        // Step 1: Add new text column for JSON data
        Schema::table('contents', function (Blueprint $table) {
            $table->text('platforms_json')->nullable()->after('platform');
        });

        // Step 2: Copy existing platform data to new column as JSON array
        DB::table('contents')->orderBy('id')->chunk(100, function ($contents) {
            foreach ($contents as $content) {
                if ($content->platform) {
                    DB::table('contents')
                        ->where('id', $content->id)
                        ->update(['platforms_json' => json_encode([$content->platform])]);
                }
            }
        });

        // Step 3: Drop old ENUM column
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('platform');
        });

        // Step 4: Rename new column to platform
        Schema::table('contents', function (Blueprint $table) {
            $table->renameColumn('platforms_json', 'platform');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Step 1: Add temp column for single platform
        Schema::table('contents', function (Blueprint $table) {
            $table->string('platform_single')->nullable()->after('platform');
        });

        // Step 2: Extract first platform from JSON array
        DB::table('contents')->orderBy('id')->chunk(100, function ($contents) {
            foreach ($contents as $content) {
                if ($content->platform) {
                    $platforms = json_decode($content->platform, true);
                    $first = $platforms[0] ?? 'instagram';
                    DB::table('contents')
                        ->where('id', $content->id)
                        ->update(['platform_single' => $first]);
                }
            }
        });

        // Step 3: Drop text column
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('platform');
        });

        // Step 4: Rename to platform
        Schema::table('contents', function (Blueprint $table) {
            $table->renameColumn('platform_single', 'platform');
        });
    }
};
