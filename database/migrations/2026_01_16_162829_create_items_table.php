<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name');
            $table->string('sku')->unique();

            $table->string('file_photo')->nullable();
            $table->text('description')->nullable();

            $table->integer('qty')->default(0);
            $table->integer('reorder_level')->default(5);

            $table->decimal('cost', 12, 2)->default(0);
            $table->decimal('price', 12, 2)->default(0);

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->softDeletes();
            $table->timestamps();

            $table->index(['name', 'sku']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
