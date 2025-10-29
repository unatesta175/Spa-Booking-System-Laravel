<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ServiceCategory;

class Service extends Model
{
    use HasFactory;
    public $timestamps = true; // This is true by default
    protected $fillable = [
        'name',
        'details',
        'extradetails',
        'price',
        'duration',
        'category_id',
        'type',
        'image_01',
        'image_02',
        'image_03',
    ];

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // public function getFormattedDurationAttribute()
    // {
    //     $hours = floor($this->duration / 60);
    //     $minutes = $this->duration % 60;

    //     $formattedDuration = '';
    //     if ($hours > 0) {
    //         $formattedDuration .= $hours . ' hour' . ($hours > 1 ? 's' : '');
    //     }
    //     if ($minutes > 0) {
    //         $formattedDuration .= ($formattedDuration ? ' ' : '') . $minutes . ' minute' . ($minutes > 1 ? 's' : '');
    //     }

    //     return $formattedDuration;
    // }

    public function getFormattedDurationAttribute()
{
    $hours = floor($this->duration / 60);
    $minutes = $this->duration % 60;

    $formattedDuration = '';
    if ($hours > 0) {
        $formattedDuration .= $hours . ' jam' . ($hours > 1 ? '' : ''); // No pluralization for 'jam'
    }
    if ($minutes > 0) {
        $formattedDuration .= ($formattedDuration ? ' ' : '') . $minutes . ' minit' . ($minutes > 1 ? '' : ''); // No pluralization for 'minit'
    }

    return $formattedDuration;
}

public function getFormattedDurationAttribute30()
{
    // Add 30 minutes to the original duration
    $totalDuration = $this->duration + 30;

    $hours = floor($totalDuration / 60);
    $minutes = $totalDuration % 60;

    $formattedDuration = '';
    if ($hours > 0) {
        $formattedDuration .= $hours . ' jam' . ($hours > 1 ? '' : ''); // No pluralization for 'jam'
    }
    if ($minutes > 0) {
        $formattedDuration .= ($formattedDuration ? ' ' : '') . $minutes . ' minit' . ($minutes > 1 ? '' : ''); // No pluralization for 'minit'
    }

    return $formattedDuration;
}


}
