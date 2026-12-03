<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_checks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agent_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('check_date');

            $table->enum('status', ['ok', 'problem']);

            $table->text('damage_note')->nullable();

            $table->foreignId('checked_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('ticket_id')
                ->nullable()
                ->constrained('tickets')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['agent_id', 'check_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_checks');
    }
};