<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicesTable extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();;
            $table->text('details');
            $table->text('extradetails');
            $table->decimal('price', 10);
            $table->decimal('duration', 10);
            $table->foreignId('category_id')->constrained('service_categories')->onDelete('cascade'); // Use foreignId for category_id
            $table->string('type');
            $table->string('image_01')->nullable(); // Make this nullable
    $table->string('image_02')->nullable(); // Make this nullable
    $table->string('image_03')->nullable(); // Make this nullable
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
}
