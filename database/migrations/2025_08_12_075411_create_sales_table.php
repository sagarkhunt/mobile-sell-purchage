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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->string('customer_name');
            $table->string('customer_mobile');
            $table->text('address');
            $table->string('mobile_model');
            $table->decimal('sell_price', 10, 2);
            $table->string('imei_no')->nullable();
            $table->string('invoice_bill_photo')->nullable();

            // Exchange details
            $table->string('exchange_model')->nullable();
            $table->string('exchange_imei')->nullable();
            $table->decimal('exchange_price', 10, 2)->nullable();
            $table->text('exchange_condition')->nullable();

            $table->timestamps();

            // Add indexes for frequently searched columns
            $table->index(['customer_name', 'mobile_model', 'imei_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
