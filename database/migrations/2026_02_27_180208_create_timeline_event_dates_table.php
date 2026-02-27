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
        Schema::create('timeline_event_dates', function (Blueprint $table) {
            $table  ->uuid('id');
            $table  ->primary('id');

            $table  ->uuid('event_id');
            $table  ->uuid('date_group_id');

            $table  ->integer('index'); // primary ordering priority
            $table  ->integer('year');
            $table  ->integer('month')->nullable();
            $table  ->integer('day')->nullable();

            $table  ->boolean('reverse_year')->default(false);
            $table  ->string('setting')->nullable();
            $table  ->string('color')->nullable();

            $table  ->timestamps();

            $table  ->foreign('event_id')
                    ->references('id')
                    ->on('timeline_events')
                    ->cascadeOnDelete();

            $table  ->foreign('date_group_id')
                    ->references('id')
                    ->on('timeline_event_date_groups')
                    ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeline_event_dates');
    }
};
