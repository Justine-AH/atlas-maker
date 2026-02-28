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
        Schema::create('timeline_event_date_groups', function (Blueprint $table) {
            $table  ->uuid('id');
            $table  ->primary('id');

            $table  ->uuid('track_id');

            $table  ->string('name');
            $table  ->text('description')->nullable();
            $table  ->string('color')->nullable();
            $table  ->integer('index'); // primary ordering priority

            $table  ->timestamps();

            $table  ->foreign('track_id')
                    ->references('id')
                    ->on('timeline_tracks')
                    ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeline_event_date_groups');
    }
};
