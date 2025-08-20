<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\AppointmentSlot;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function create(Request $request)
    {
        $services = Service::all();

        // Admin ke banaye slots fetch karo
        $slots = AppointmentSlot::where('is_booked', 0)->orderBy('slot_date')->get();

        return view('appointment.create', compact('services', 'slots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'slot_id' => 'required|exists:appointment_slots,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email'
        ]);

        $slot = AppointmentSlot::findOrFail($request->slot_id);

        if ($slot->is_booked) {
            return back()->with('error', 'This slot is already booked.');
        }

        Appointment::create([
            'service_id'      => $slot->service_id,
            'customer_name'   => $request->customer_name,
            'customer_email'  => $request->customer_email,
            'appointment_date'=> $slot->slot_date,
            'appointment_time'=> $slot->slot_time,
            'status'          => 'pending'
        ]);

        $slot->update(['is_booked' => 1]);

        return redirect()->route('appointment.create')->with('success', 'Appointment booked successfully!');
    }

    public function booking()
{
    // Current month aur year ke slots nikalna
    $month = request()->get('month', now()->month);
    $year = request()->get('year', now()->year);

    $slots = AppointmentSlot::whereYear('slot_date', $year)
                ->whereMonth('slot_date', $month)
                ->get()
                ->groupBy('slot_date');

    return view('appointment.booking', compact('slots', 'month', 'year'));
}
}

