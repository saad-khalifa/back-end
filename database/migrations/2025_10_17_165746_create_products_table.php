<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // عمود المفتاح الأساسي (Primary Key)
            $table->string('name'); // اسم المنتج
            $table->decimal('price', 8, 2); // سعر المنتج (يحتوي على 8 أرقام و2 منازل عشرية)
            $table->integer('stock'); // عدد المنتجات في المخزون
            $table->timestamps(); // تاريخ الإنشاء والتحديث
        });
    }

    public function down()
    {
        Schema::dropIfExists('products'); // حذف الجدول إذا تم التراجع عن الميجريشن
    }
}
