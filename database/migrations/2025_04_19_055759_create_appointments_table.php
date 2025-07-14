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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('platform_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('purchase_order', 20)->nullable();
            $table->string('sku_customer')->nullable();
            $table->string('market')->nullable();
            $table->text('description')->nullable();
            $table->string('transport_company')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_document')->nullable();
            $table->string('plate')->nullable();
            $table->json('products')->nullable();
            $table->longText('observations')->nullable();
            $table->string('status')->default('pendiente');
            $table->string('orden_despacho')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
