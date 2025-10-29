<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Define the table name if it doesn't follow Laravel's naming conventions
    // protected $table = 'appointments';

    // Specify the fillable attributes
    protected $fillable = [
        'appointment_id',
        'user_id',
        'staff_id',
        'service_id',
        'token',
        'billcode',
        'date',
        'timeslot',
        'starttime',
        'endtime',
        'duration',
        'bookingstat',
        'remarks',
        'datetimecancelled',
        'pay_method',
        'pay_type',
        'pay_amount',
        'pay_datetime',
        'pay_stat',
    ];

    // Optionally, specify the relationships with other models
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
