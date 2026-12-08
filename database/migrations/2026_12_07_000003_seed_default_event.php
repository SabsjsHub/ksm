<?php

use App\Models\Event;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Event::count() === 0) {
            $columns = array_flip(Schema::getColumnListing('events'));
            $attrs = array_intersect_key(Event::defaultTemplateAttributes(), $columns);
            Event::create($attrs);
        }
    }

    public function down(): void
    {
        // Leave events intact on rollback unless events table is dropped.
    }
};
