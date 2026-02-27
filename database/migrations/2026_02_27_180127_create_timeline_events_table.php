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
        Schema::create('timeline_events', function (Blueprint $table) {
            $table  ->uuid('id')->primary();

            $table  ->foreignUuid('track_id')
                    ->constrained('timeline_tracks')
                    ->cascadeOnDelete();

            $table  ->foreignUuid('group_id')
                    ->nullable()
                    ->constrained('timeline_event_groups')
                    ->nullOnDelete();

            $table  ->string('title');
            $table  ->longText('body')->nullable();

            $table  ->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeline_events');
    }
};