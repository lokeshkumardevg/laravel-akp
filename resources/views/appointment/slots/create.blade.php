@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Appointment Slot</h2>
    <form action="{{ route('admin.slots.store') }}" method="POST">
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
            <label class="form-label">Date</label>
            <input type="date" name="slot_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Time</label>
            <input type="time" name="slot_time" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Create Slot</button>
    </form>
</div>
@endsection
