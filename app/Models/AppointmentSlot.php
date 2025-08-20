<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentSlot extends Model
{
    protected $fillable = ['service_id', 'slot_date', 'slot_time', 'is_booked'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
