<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('reporter_name')->nullable()->after('reporter_id');
            $table->string('ticket_number')->nullable()->unique()->after('id');

            $table->foreignId('reporter_id')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['reporter_id']);
            $table->dropUnique(['ticket_number']);
            $table->dropColumn(['reporter_name', 'ticket_number']);

            $table->foreignId('reporter_id')
                ->nullable(false)
                ->change();
        });
    }
};
