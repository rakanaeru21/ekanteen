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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // penjual yang memiliki produk
            $table->string('name'); // nama produk/menu
            $table->text('description')->nullable(); // deskripsi produk
            $table->decimal('price', 8, 2); // harga produk (max 999,999.99)
            $table->string('image')->nullable(); // foto makanan
            $table->enum('category', ['makanan', 'minuman', 'snack'])->default('makanan'); // kategori
            $table->integer('stock')->default(0); // stok produk
            $table->enum('status', ['active', 'inactive'])->default('active'); // status produk
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
