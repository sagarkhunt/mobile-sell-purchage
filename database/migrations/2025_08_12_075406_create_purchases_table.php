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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->string('customer_name');
            $table->string('customer_mobile');
            $table->text('address');
            $table->string('mobile_model');
            $table->decimal('purchase_price', 10, 2);
            $table->string('imei_no')->nullable();
            $table->string('id_proof_front')->nullable();
            $table->string('id_proof_back')->nullable();
            $table->string('invoice_bill_photo');
            $table->string('live_photo')->nullable();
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
        Schema::dropIfExists('purchases');
    }
};
