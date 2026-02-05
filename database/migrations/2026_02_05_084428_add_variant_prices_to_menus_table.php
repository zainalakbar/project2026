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
        Schema::table('menus', function (Blueprint $table) {
            $table->decimal('price_hot', 10, 2)->nullable()->after('price');
            $table->decimal('price_ice', 10, 2)->nullable()->after('price_hot');
            $table->decimal('price', 10, 2)->nullable()->change(); // Make base price nullable
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['price_hot', 'price_ice']);
            $table->decimal('price', 10, 2)->nullable(false)->change();
        });
    }
};
