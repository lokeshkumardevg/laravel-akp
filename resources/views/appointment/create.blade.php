@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Book Appointment</h2>
        <p class="text-muted">Choose your service and select a date & time slot.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Service</label>
                    <select name="service_id" class="form-select" required>
                        <option value="">-- Select Service --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <h6>Available Slots</h6>
                    <div class="row">
                        @foreach($slots as $slot)
                            <div class="col-md-4 mb-2">
                                <label class="btn btn-outline-primary w-100">
                                    <input type="radio" name="slot_id" value="{{ $slot->id }}" required>
                                    {{ \Carbon\Carbon::parse($slot->slot_date)->format('M d, Y') }}
                                    - {{ \Carbon\Carbon::parse($slot->slot_time)->format('h:i A') }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Your Name</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Your Email</label>
                    <input type="email" name="customer_email" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Book Appointment</button>
            </form>
        </div>
    </div>
</div>
@endsection
