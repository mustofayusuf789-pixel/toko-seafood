<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // Belanja Stok, Es Balok, Packaging, Transport, Operasional
            $table->string('description');
            $table->decimal('amount', 14, 2);
            // Opsional: jika pengeluaran untuk kulakan ikan, otomatis nambah stok
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('restock_kg', 12, 2)->nullable();
            $table->date('expense_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};