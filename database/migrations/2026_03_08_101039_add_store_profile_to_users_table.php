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
        Schema::table('users', function (Blueprint $table) {
            $table->string('store_name')->nullable()->after('saldo');
            $table->text('store_description')->nullable()->after('store_name');
            $table->string('store_image')->nullable()->after('store_description');
            $table->string('store_address')->nullable()->after('store_image');
            $table->string('store_phone', 20)->nullable()->after('store_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['store_name', 'store_description', 'store_image', 'store_address', 'store_phone']);
        });
    }
};
