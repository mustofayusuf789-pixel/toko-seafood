<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('destination');
            $table->string('items_summary');
            $table->date('delivery_date');
            $table->string('delivery_time')->nullable();
            $table->string('driver_info')->nullable();
            $table->enum('status', ['pending', 'on_delivery', 'delivered'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};