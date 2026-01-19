<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')->constrained()->cascadeOnDelete();

            // in/out/adjust
            $table->enum('type', ['in','out','adjust'])->index();

            // Purchase / Sale / Adjust
            $table->enum('source', ['purchase','sale','adjust'])->index();

            // points to purchase_orders.id or sale_orders.id (optional)
            $table->unsignedBigInteger('source_id')->nullable()->index();
            $table->string('doc_no')->nullable()->index();

            // qty always positive; type decides direction
            $table->integer('qty')->default(0);

            // cost/price at time of movement (optional)
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->decimal('unit_price', 12, 2)->default(0);

            $table->text('reason')->nullable(); // for adjust: damaged/expired/lost...

            $table->timestamp('moved_at')->useCurrent()->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
