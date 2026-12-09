<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('customer_name')->default('Pembeli Umum / Grosir');
            $table->decimal('qty_kg', 12, 2); // Jumlah keluar dalam Kg (misal 1000 = 1 Ton)
            $table->decimal('total_price', 14, 2);
            $table->enum('source', ['kasir_manual', 'order_web'])->default('kasir_manual');
            $table->date('sale_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};