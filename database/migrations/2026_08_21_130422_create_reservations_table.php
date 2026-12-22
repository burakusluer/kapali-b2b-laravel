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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('demand_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('buyer_company_id')
                ->constrained('companies')
                ->restrictOnDelete();

            $table->foreignId('seller_company_id')
                ->constrained('companies')
                ->restrictOnDelete();

            $table->decimal('quantity', 20, 6);
            $table->decimal('unit_price', 20, 2);

            $table->timestamp('reserved_at');
            $table->timestamp('expires_at');

            $table->string('status', 32)->default('active')->index();
            $table->timestamps();

            $table->index(['buyer_company_id', 'status']);
            $table->index(['seller_company_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
