@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Book an Appointment</h2>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div>   @endif

    <div class="row">
        @forelse($services as $service)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">{{ $service->name }}</h4>
                        @if($service->description)
                            <p class="card-text">{{ $service->description }}</p>
                        @endif
                        @isset($service->price)
                            <p class="mb-1"><strong>Price:</strong> ₹{{ number_format($service->price, 2) }}</p>
                        @endisset
                        @isset($service->duration)
                            <p class="text-muted"><small>Duration: {{ $service->duration }} mins</small></p>
                        @endisset

                        <form action="{{ route('appointments.store') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="service_id" value="{{ $service->id }}">

                            <div class="mb-2">
                                <label class="form-label">Your Name</label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Email (optional)</label>
                                <input type="email" name="customer_email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Choose a Slot</label>
                                <select name="slot_id" class="form-select" required>
                                    <option value="">-- Select Slot --</option>
                                    @forelse($service->appointmentSlots as $slot)
                                        @if(!$slot->is_booked)
                                            <option value="{{ $slot->id }}">
                                                {{ \Carbon\Carbon::parse($slot->slot_date)->format('d M Y') }}
                                                ({{ \Carbon\Carbon::parse($slot->slot_time)->format('h:i A') }})
                                            </option>
                                        @endif
                                    @empty
                                        <option disabled>No slots available</option>
                                    @endforelse
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No services found.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
