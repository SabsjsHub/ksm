<?php

use App\Models\Event;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (Event::count() === 0) {
            Event::create(Event::defaultTemplateAttributes());
        }
    }

    public function down(): void
    {
        // Leave events intact on rollback unless events table is dropped.
    }
};
