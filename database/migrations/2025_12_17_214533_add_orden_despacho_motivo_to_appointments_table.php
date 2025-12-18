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
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('orden_despacho_motivo', 30)->nullable()->after('orden_despacho');
            $table->string('orden_despacho_motivo_detalle', 255)->nullable()->after('orden_despacho_motivo');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['orden_despacho_motivo', 'orden_despacho_motivo_detalle']);
        });
    }
};
