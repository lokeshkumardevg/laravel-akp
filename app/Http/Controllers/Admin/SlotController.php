<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\AppointmentSlot;

class SlotController extends Controller
{
    public function index()
    {
        $slots = AppointmentSlot::with('service')->orderBy('slot_date')->orderBy('slot_time')->get();
        return view('admin.slots.index', compact('slots'));
    }

    public function create()
    {
        $services = Service::all();
        return view('admin.slots.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'slot_date'  => 'required|date',
            'slot_time'  => 'required',
        ]);

        AppointmentSlot::create([
            'service_id' => $request->service_id,
            'slot_date'  => $request->slot_date,
            'slot_time'  => $request->slot_time,
            'is_booked'  => 0
        ]);

        return redirect()->route('admin.slots.index')->with('success', 'Slot created successfully');
    }
}
