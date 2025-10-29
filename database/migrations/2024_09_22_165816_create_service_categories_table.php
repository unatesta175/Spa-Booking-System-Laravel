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
    Schema::create('service_categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable(); // Add description field
        $table->string('image')->nullable(); // Make this nullable
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('service_categories');
}

};
