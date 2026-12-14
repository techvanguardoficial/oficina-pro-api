<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ajuste por oficina: mostrar ou não "Pago" e "Falta pagar" no PDF da OS.
 * Começa ligado para manter o PDF como já era.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('show_payments_on_os_pdf')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('show_payments_on_os_pdf');
        });
    }
};
