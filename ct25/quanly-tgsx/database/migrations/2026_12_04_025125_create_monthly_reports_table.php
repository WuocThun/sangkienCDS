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
    Schema::create('monthly_reports', function (Blueprint $table) {
        $table->id();

        $table->foreignId('unit_id')
            ->constrained('units')
            ->restrictOnDelete();

        $table->unsignedTinyInteger('month');
        $table->unsignedSmallInteger('year');

        $table->enum('status', [
            'draft',
            'submitted',
            'revision',
            'approved'
        ])->default('draft');

        $table->foreignId('submitted_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->foreignId('approved_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->timestamp('submitted_at')->nullable();
        $table->timestamp('approved_at')->nullable();

        $table->text('feedback')->nullable();

        $table->timestamps();

        $table->unique(['unit_id', 'month', 'year']);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_reports');
    }
};
