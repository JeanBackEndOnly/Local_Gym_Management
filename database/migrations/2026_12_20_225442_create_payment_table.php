<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('walk_in_id')->nullable()->constrained('walk_in')->restrictOnDelete();
            $table->foreignId('processed_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('product_sale_id')->nullable()->constrained('product_sale')->restrictOnDelete();
            $table->foreignId('contract_id')->nullable()->constrained('contract')->restrictOnDelete();
            $table->foreignId('member_id')->nullable()->constrained('membership')->restrictOnDelete();
            $table->string('payment_type');
            $table->string('payment_method');
            $table->decimal('payment_amount', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->enum('payment_status', ['Paid', 'Pending', 'Voided'])->default('Paid');
            $table->string('transaction_id')->nullable()->index();
            $table->string('receipt_number')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment');
    }
};