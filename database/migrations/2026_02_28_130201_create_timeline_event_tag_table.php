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
        Schema::create('timeline_event_tag', function (Blueprint $table) {

            $table  ->foreignUuid('timeline_event_id')
                    ->constrained('timeline_events')
                    ->cascadeOnDelete();

            $table  ->foreignUuid('timeline_tag_id')
                    ->constrained('timeline_tags')
                    ->cascadeOnDelete();

            $table->primary([
                'timeline_event_id',
                'timeline_tag_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timeline_event_tag');
    }
};
