<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('membership')->restrictOnDelete();
            $table->string('contract_type');
            $table->date('contract_start');
            $table->date('contract_end');
            $table->decimal('contract_price', 10, 2);
            $table->enum('contract_status', ['Active', 'Expired', 'Terminated'])->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract');
    }
};