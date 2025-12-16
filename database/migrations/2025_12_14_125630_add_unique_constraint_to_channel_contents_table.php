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
        Schema::table('channel_contents', function (Blueprint $table) {
            $table->unique(['channel_id', 'content_type', 'content_id'], 'channel_content_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('channel_contents', function (Blueprint $table) {
            $table->dropUnique('channel_content_unique');
        });
    }
};
