<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand'); // Apple, Samsung, vs.
            $table->string('model');
            $table->text('description')->nullable();
            $table->decimal('purchase_price', 10, 2);
            $table->decimal('sale_price', 10, 2);
            $table->integer('stock_quantity')->default(0);
            $table->string('barcode')->unique();
            $table->string('imei')->nullable()->unique();
            $table->string('color')->nullable();
            $table->integer('storage')->nullable(); // GB cinsinden
            $table->integer('ram')->nullable(); // GB cinsinden
            $table->string('condition'); // new, used, refurbished
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}