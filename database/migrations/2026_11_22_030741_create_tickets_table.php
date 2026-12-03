<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // tambah kolom ke tabel users yang sudah ada
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email'); // user / it / admin
            $table->string('phone')->nullable()->after('role');      // nomor wa it
        });

        // buat tabel tickets
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users');
            $table->text('trouble');
            $table->string('status')->default('open'); // open | in_progress | resolved
            $table->text('resolution')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone']);
        });
    }
};