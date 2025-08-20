<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'service_id','customer_name','customer_email',
        'appointment_date','appointment_time','status'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
