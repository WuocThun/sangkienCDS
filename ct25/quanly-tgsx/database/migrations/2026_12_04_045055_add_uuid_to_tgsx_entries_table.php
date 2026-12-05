<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tgsx_entries', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('tgsx_entries', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropColumn('uuid');
        });
    }
};