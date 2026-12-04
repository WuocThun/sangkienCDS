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
    Schema::create('tgsx_entries', function (Blueprint $table) {
        $table->id();

        // Thông tin đơn vị và người nhập
  $table->foreignId('unit_id')
    ->constrained('units')
    ->restrictOnDelete();

      $table->foreignId('user_id')
    ->constrained('users')
    ->restrictOnDelete();

        // Thông tin phát sinh
        $table->date('entry_date');
        $table->string('content', 255);
        $table->string('unit_name', 50)->nullable();

        // Đơn giá và số lượng
        $table->decimal('unit_price', 18, 2)->default(0);
        $table->decimal('quantity', 18, 3)->default(0);
        $table->decimal('amount', 18, 2)->default(0);

        // Nhập trạm chế biến, bếp ăn
        $table->decimal('processing_quantity', 18, 3)->default(0);
        $table->decimal('processing_amount', 18, 2)->default(0);

        // Sử dụng khác
        $table->decimal('other_quantity', 18, 3)->default(0);
        $table->decimal('other_amount', 18, 2)->default(0);

        // Kết quả hạch toán
        $table->decimal('profit', 18, 2)->default(0);
        $table->decimal('carry_forward', 18, 2)->default(0);

        $table->text('note')->nullable();

        $table->timestamps();

        $table->index(['unit_id', 'entry_date']);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tgsx_entries');
    }
};
