<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReviewsTable extends Migration
{
    public function up()
{
    Schema::create('reviews', function (Blueprint $table) {
        $table->id(); 
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        $table->foreignId('product_id')->constrained()->onDelete('cascade'); 
        $table->text('text'); 
        $table->integer('rating'); 
        $table->boolean('is_approved')->default(false); 
        $table->timestamps();
    });
}
}
