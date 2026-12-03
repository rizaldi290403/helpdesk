<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_check_reports', function (Blueprint $table) {
            $table->id();
            $table->date('check_date')->unique();
            $table->text('explanation')->nullable();
            $table->foreignId('submitted_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_check_reports');
    }
};
