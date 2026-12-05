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
    Schema::create('tgsx_sheet_syncs', function (Blueprint $table) {
        $table->id();

        $table->foreignId('tgsx_entry_id')
            ->constrained('tgsx_entries')
            ->cascadeOnDelete();

        $table->string('sheet_name', 50);
        $table->unsignedInteger('row_number');

        $table->timestamp('last_synced_at')->nullable();
        $table->string('last_synced_hash', 64)->nullable();

        $table->timestamps();

        $table->unique(
            ['tgsx_entry_id', 'sheet_name'],
            'tgsx_entry_sheet_unique'
        );

        $table->unique(
            ['sheet_name', 'row_number'],
            'tgsx_sheet_row_unique'
        );
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tgsx_sheet_syncs');
    }
};
