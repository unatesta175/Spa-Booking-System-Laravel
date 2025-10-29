<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_id')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Foreign key to users table for clients
            $table->foreignId('staff_id')->constrained('users')->onDelete('cascade'); // Foreign key to users table for staff
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->string('token')->nullable();
            $table->string('billcode')->nullable();
            $table->date('date');
            $table->string('timeslot');
            $table->time('starttime');
            $table->time('endtime');
            $table->decimal('duration', 5, 2);
            $table->string('bookingstat');
            $table->text('remarks')->nullable();
            $table->timestamp('datetimecancelled')->useCurrent();
            $table->string('pay_method')->nullable();
            $table->string('pay_type')->nullable();
            $table->decimal('pay_amount', 10, 2);
            $table->timestamp('pay_datetime')->nullable();
            $table->string('pay_stat');
            $table->timestamps();

            // Indexes if needed
            // $table->index('booking_id');
            // $table->index('billcode');
        });
    }

    public function down()
    {
        Schema::dropIfExists('appointments');
    }
}

