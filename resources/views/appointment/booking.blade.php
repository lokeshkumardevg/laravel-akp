@extends('layouts.app')

@section('content')
<div class="container my-5">

    <!-- Title -->
    <div class="text-center mb-200">
        <h2 class="fw-bold">One time Consultancy</h2>
        <p class="text-muted">
            We offer one-time consultancy and monthly retainer services, covering 
            <span class="text-danger fw-bold">Income Tax filing & cases, GST filing & cases, banking compliance, bank freeze/unfreeze services, FEMA compliance, import-export licenses, and ED compliance & cases.</span>
            Book an appointment today to get expert assistance!
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex shadow rounded overflow-hidden">
                
                <!-- Left Sidebar -->
                <div class="bg-dark text-white p-4" style="width: 280px; margin-top:20px;">
                    <h6 class="mb-4">Steps</h6>
                    <nav class="nav flex-column">
                        <a href="#" class="nav-link text-white mb-2"><span class="text-success">✔</span> Service Selection</a>
                        <a href="#" class="nav-link text-info mb-2 fw-bold"><span class="text-primary">●</span> Date & Time</a>
                        <a href="#" class="nav-link text-white mb-2">○ Your Information</a>
                        <a href="#" class="nav-link text-white">○ Payments</a>
                    </nav>
                </div>

                <!-- Right Side -->
                <div class="flex-grow-1 bg-white p-4">
                    <h6 class="mb-3">Select Date & Time</h6>

                    <!-- Month-Year Filter -->
                    <form method="GET" class="d-flex mb-3">
                        <select name="month" class="form-select w-auto me-2" onchange="this.form.submit()">
                            @foreach(range(1,12) as $m)
                                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                        <select name="year" class="form-select w-auto" onchange="this.form.submit()">
                            @foreach(range(now()->year, now()->year+2) as $y)
                                <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </form>

                    <!-- Calendar -->
                    <div class="calendar border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between fw-bold mb-2 text-center">
                            <span class="flex-fill">Mon</span>
                            <span class="flex-fill">Tue</span>
                            <span class="flex-fill">Wed</span>
                            <span class="flex-fill">Thu</span>
                            <span class="flex-fill">Fri</span>
                            <span class="flex-fill">Sat</span>
                            <span class="flex-fill">Sun</span>
                        </div>

                        @php
                            $firstDay = \Carbon\Carbon::createFromDate($year,$month,1);
                            $lastDay = $firstDay->copy()->endOfMonth();
                            $startWeek = $firstDay->startOfWeek();
                            $endWeek = $lastDay->copy()->endOfWeek();
                        @endphp

                        @for($date = $startWeek; $date <= $endWeek; $date->addDay())
                            @if($date->dayOfWeek == 1) <!-- Monday start row -->
                                <div class="d-flex text-center mb-2">
                            @endif

                            @php 
                                $hasSlots = isset($slots[$date->toDateString()]);
                            @endphp

                            <div class="flex-fill py-2 border rounded mx-1 
                                {{ $hasSlots ? 'bg-light hover-day' : 'bg-secondary text-white' }}"
                                data-date="{{ $date->toDateString() }}">
                                {{ $date->month == $month ? $date->day : '' }}
                            </div>

                            @if($date->dayOfWeek == 0) <!-- Sunday end row -->
                                </div>
                            @endif
                        @endfor
                    </div>

                    <!-- Time Slots -->
                    <div id="time-slots" class="mb-3" style="display:none;">
                        <h6>Available Time Slots</h6>
                        <div id="slots-container" class="d-flex flex-wrap gap-2"></div>
                    </div>

                    <p id="selected-slot" class="fw-bold"></p>
                    <button class="btn btn-primary" style="display:none;" id="continue-btn">Continue</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-day:hover { background: #e3f2fd; cursor: pointer; }
    .btn-outline-primary.active { background: #0d6efd; color: white; }
</style>

<script>
    const slots = @json($slots);
    const slotBox = document.getElementById("time-slots");
    const slotsContainer = document.getElementById("slots-container");
    const selectedSlot = document.getElementById("selected-slot");
    const continueBtn = document.getElementById("continue-btn");

    document.querySelectorAll(".hover-day").forEach(day => {
        day.addEventListener("click", () => {
            let date = day.dataset.date;
            slotsContainer.innerHTML = "";
            if(slots[date]) {
                slotBox.style.display = "block";
                slots[date].forEach(slot => {
                    let btn = document.createElement("button");
                    btn.className = "btn btn-outline-primary btn-sm";
                    btn.innerText = slot.slot_time;
                    btn.onclick = () => {
                        document.querySelectorAll("#slots-container button").forEach(b => b.classList.remove("active"));
                        btn.classList.add("active");
                        selectedSlot.innerText = "Selected: " + date + " - " + slot.slot_time;
                        continueBtn.style.display = "inline-block";
                    };
                    slotsContainer.appendChild(btn);
                });
            } else {
                slotBox.style.display = "none";
                selectedSlot.innerText = "";
                continueBtn.style.display = "none";
            }
        });
    });
</script>
@endsection
