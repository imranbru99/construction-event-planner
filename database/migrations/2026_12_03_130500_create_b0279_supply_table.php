<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0279_supply', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->unsignedInteger('lead_days')->default(0);
            $table->string('contact_name');
            $table->string('warehouse_name');
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0279_supply');
    }
};
