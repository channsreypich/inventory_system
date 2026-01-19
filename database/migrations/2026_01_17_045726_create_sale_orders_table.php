<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sale_orders', function (Blueprint $table) {
            $table->id();

            $table->string('so_no')->unique(); // SO-YYYYMMDD-0001
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            $table->enum('status', ['draft','invoiced','cancelled'])->default('draft')->index();

            $table->string('currency', 10)->default('USD');
            $table->enum('discount_type', ['amount','percent'])->default('amount');
            $table->decimal('discount_value', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('vat_percent', 8, 2)->default(0);
            $table->decimal('vat_amount', 12, 2)->default(0);

            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);

            $table->text('note')->nullable();

            $table->timestamp('ordered_at')->nullable();
            $table->timestamp('invoiced_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_orders');
    }
};
