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
        Schema::table('contents', function (Blueprint $table) {
            // Format type (FEED, Feed Slide, Carousel, etc)
            $table->enum('format', [
                'feed',
                'feed_slide',
                'carousel',
                'repost_title',
                'medpart',
                'instastory',
                'specific_design'
            ])->default('feed')->after('platform');

            // Source Image - can be file upload or URL link
            $table->string('source_image_url')->nullable()->after('content_body');
            $table->string('source_image_file')->nullable()->after('source_image_url');

            // Caption for the content
            $table->text('caption')->nullable()->after('source_image_file');

            // Executor - who will execute/post the content
            $table->foreignId('executor_id')->nullable()->constrained('users')->nullOnDelete()->after('caption');

            // Note for additional information
            $table->text('note')->nullable()->after('executor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropForeign(['executor_id']);
            $table->dropColumn([
                'format',
                'source_image_url',
                'source_image_file',
                'caption',
                'executor_id',
                'note',
            ]);
        });
    }
};
