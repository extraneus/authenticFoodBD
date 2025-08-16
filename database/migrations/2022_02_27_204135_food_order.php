<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FoodOrder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('food_order', function (Blueprint $table) {
            // Change from integer() to unsignedBigInteger()
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('food_id');

            $table->integer('quantity');

            // Foreign key constraints
            $table->foreign('order_id')
                  ->references('id')
                  ->on('orders')
                  ->onDelete('cascade');

            $table->foreign('food_id')
                  ->references('id')
                  ->on('food')
                  ->onDelete('cascade');

            // Add composite primary key (recommended for pivot tables)
            $table->primary(['order_id', 'food_id']);

            // Add timestamps (optional but recommended)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('food_order');
    }
}
