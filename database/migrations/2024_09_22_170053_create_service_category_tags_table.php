<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('service_category_tags', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('service_category_id');
        $table->unsignedBigInteger('service_tag_id');
        $table->foreign('service_category_id')->references('id')->on('service_categories')->onDelete('cascade');
        $table->foreign('service_tag_id')->references('id')->on('service_tags')->onDelete('cascade');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('service_category_tags');
}

};
