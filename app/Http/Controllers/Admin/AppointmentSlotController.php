<?php

namespace App\Http\Controllers\Admin;
namespace App\Http\Controllers;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\AppointmentSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentSlotController extends Controller
{
    public function index()
    {
        // $services अब Blade को जाएगा
        $services = Service::with(['appointmentSlots' => function ($q) {
            $q->where('is_booked', 0)->orderBy('slot_date')->orderBy('slot_time');
        }])->orderBy('name')->get();

        return view('appointments.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'     => 'required|exists:services,id',
            'slot_id'        => 'required|exists:appointment_slots,id',
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'nullable|email',
        ]);

        $slot = AppointmentSlot::where('id', $data['slot_id'])
                ->where('service_id', $data['service_id'])
                ->where('is_booked', 0)
                ->firstOrFail();

        DB::transaction(function () use ($slot, $data) {
            Appointment::create([
                'service_id'       => $slot->service_id,
                'customer_name'    => $data['customer_name'],
                'customer_email'   => $data['customer_email'] ?? null,
                'appointment_date' => $slot->slot_date,
                'appointment_time' => $slot->slot_time,
                'status'           => 'pending',
            ]);

            $slot->update(['is_booked' => 1]);
        });

        return back()->with('success', 'Appointment booked!');
    }
}
