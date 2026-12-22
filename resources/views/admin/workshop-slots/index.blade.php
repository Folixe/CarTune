@extends('layouts.admin')
@section('title', 'Jadwal Workshop & Slot')

@section('content')
<style>
    /* Override Admin Main Wrapper to match Light Canvas Design */
    #admin-main-wrapper {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #admin-default-header {
        display: none !important;
    }

    .sca-admin-workshop {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        color: #141414;
        max-width: 1220px;
    }

    /* Header Bar */
    .sca-header-row {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 22px;
    }
    @media (min-width: 768px) {
        .sca-header-row {
            flex-direction: row;
            align-items: flex-start;
            justify-content: space-between;
        }
    }
    .sca-eyebrow {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #3B6E14;
        margin-bottom: 6px;
    }
    .sca-page-title {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #11120F;
        line-height: 1.15;
        margin-bottom: 6px;
    }
    .sca-page-subtitle {
        font-size: 13.5px;
        color: #6B6C66;
        line-height: 1.5;
    }

    /* Primary Lime Button */
    .sca-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background-color: #D2FF28;
        color: #11120F;
        font-size: 12.5px;
        font-weight: 800;
        padding: 12px 28px;
        border-radius: 10px;
        border: 1px solid #C3F01C;
        text-decoration: none;
        white-space: nowrap;
        min-width: 210px;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-btn-primary:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }

    /* Shop Closure Alert Banner */
    .sca-closure-alert {
        background: #FCE3E3;
        border: 1px solid #F3BABA;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .sca-closure-alert-title {
        font-size: 12.5px;
        font-weight: 800;
        color: #982B2B;
    }
    .sca-closure-alert-desc {
        font-size: 11.5px;
        color: #7D2323;
        margin-top: 2px;
    }

    /* Main 2-Column Layout */
    .sca-schedule-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .sca-schedule-layout {
            grid-template-columns: minmax(0, 1fr) 330px;
        }
    }

    /* Cards */
    .sca-card {
        min-width: 0;
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 18px;
        padding: 18px 16px 22px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    @media (min-width: 640px) {
        .sca-card {
            padding: 22px 24px 26px;
        }
    }

    /* Calendar Card Top Bar */
    .sca-cal-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }
    .sca-cal-title {
        font-size: 17px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
    }
    .sca-cal-nav {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .sca-cal-nav-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 32px;
        min-width: 32px;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #E3E5DC;
        background: #FFFFFF;
        color: #141414;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .sca-cal-nav-btn:hover {
        background: #F4F5ED;
        border-color: #C7C9BE;
    }
    .sca-date-jump-input {
        height: 32px;
        border-radius: 8px;
        border: 1px solid #E3E5DC;
        background: #F4F5ED;
        padding: 0 10px;
        font-size: 11.5px;
        font-weight: 600;
        color: #141414;
        outline: none;
    }

    /* Weekly Timetable Grid */
    .sca-week-scroll {
        width: 100%;
        overflow-x: auto;
    }
    .sca-week-table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .sca-week-table th {
        padding: 8px 6px 12px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #7D7F78;
        text-align: center;
        border-bottom: 1px solid #EFEFE9;
    }
    .sca-week-table th.is-today-col {
        color: #2D6A23;
        font-weight: 800;
    }
    .sca-week-table th:first-child {
        width: 56px;
        text-align: left;
        border-bottom: none;
    }
    .sca-week-table td {
        height: 82px;
        padding: 6px;
        vertical-align: top;
        border-right: 1px solid #F1F2EC;
        border-bottom: 1px solid #F1F2EC;
    }
    .sca-week-table td:first-child {
        border-right: 1px solid #EFEFE9;
        border-bottom: none;
        font-size: 10.5px;
        font-weight: 600;
        color: #7D7F78;
        padding-top: 8px;
        padding-left: 0;
    }
    .sca-week-table tr:last-child td {
        border-bottom: none;
    }
    .sca-week-table td:last-child {
        border-right: none;
    }

    /* Event Blocks inside Weekly Grid */
    .sca-slot-block {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        width: 100%;
        height: 100%;
        min-height: 52px;
        padding: 6px 8px;
        border-radius: 9px;
        font-size: 10.5px;
        font-weight: 800;
        line-height: 1.25;
        text-decoration: none;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .sca-slot-block:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.06);
    }
    .sca-slot-lime {
        background-color: #D2FF28;
        color: #11120F;
    }
    .sca-slot-mint {
        background-color: #E2F1E1;
        color: #214B26;
    }
    .sca-slot-amber {
        background-color: #FBF1CE;
        color: #6B4C12;
    }
    .sca-slot-stone {
        background-color: #EAECE2;
        color: #252622;
    }
    .sca-slot-closed {
        background-color: #E6E8DE;
        color: #5C5E57;
    }
    .sca-slot-sub {
        font-size: 9.5px;
        font-weight: 600;
        opacity: 0.82;
        margin-top: 2px;
        display: block;
    }

    /* Right Card: Workshop Settings / Quick Capacity Form */
    .sca-card-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 16px;
    }
    .sca-form-group {
        margin-bottom: 13px;
    }
    .sca-label {
        display: block;
        font-size: 10.5px;
        font-weight: 600;
        color: #7D7F76;
        margin-bottom: 5px;
    }
    .sca-input {
        width: 100%;
        background-color: #F4F5ED;
        border: 1px solid #EAECE3;
        border-radius: 9px;
        padding: 9.5px 12px;
        font-size: 12px;
        font-weight: 700;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .sca-input:focus {
        border-color: #B9BCAD;
        background-color: #FFFFFF;
    }
    .sca-days-row {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 6px;
        margin-top: 4px;
    }
    .sca-day-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 4px;
        border-radius: 7px;
        background-color: #0F100D;
        color: #FFFFFF;
        font-size: 10.5px;
        font-weight: 700;
    }
    .sca-save-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #11120F;
        font-size: 12px;
        font-weight: 800;
        padding: 12px 20px;
        border-radius: 10px;
        border: 1px solid #C3F01C;
        cursor: pointer;
        margin-top: 14px;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-save-btn:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }

    /* Bottom Dark Weekly Capacity Bar */
    .sca-weekly-bar {
        background-color: #0F100D;
        border-radius: 16px;
        padding: 20px 26px;
        margin-top: 20px;
        display: grid;
        grid-template-columns: 1fr;
        gap: 18px;
        align-items: center;
    }
    @media (min-width: 768px) {
        .sca-weekly-bar {
            grid-template-columns: 200px repeat(4, minmax(0, 1fr));
        }
    }
    .sca-weekly-bar-title {
        font-size: 15px;
        font-weight: 800;
        color: #FFFFFF;
        letter-spacing: -0.01em;
    }
    .sca-weekly-metric-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #9A9C94;
        margin-bottom: 6px;
    }
    .sca-weekly-metric-val {
        font-size: 24px;
        font-weight: 800;
        color: #D2FF28;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    /* Preserved Custom Slots & Active Jobs Section */
    .sca-slots-section {
        margin-top: 22px;
    }
    .sca-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .sca-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .sca-table th {
        padding: 11px 12px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #7D7F78;
        border-bottom: 1px solid #EAECE4;
        white-space: nowrap;
    }
    .sca-table td {
        padding: 15px 12px;
        font-size: 12px;
        color: #141414;
        border-bottom: 1px solid #EFEFE9;
        vertical-align: middle;
    }
    .sca-pill-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3px 12px;
        border-radius: 9999px;
        font-size: 10.5px;
        font-weight: 700;
    }
    .sca-pill-available {
        background: #DFF0DE;
        color: #285E2E;
    }
    .sca-pill-full {
        background: #FBF1CE;
        color: #7E5A17;
    }
    .sca-pill-closed {
        background: #FCE3E3;
        color: #982B2B;
    }
    .sca-pill-inactive {
        background: #EFEFE9;
        color: #6B6C66;
    }
    .sca-row-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 12px;
        border-radius: 7px;
        border: 1px solid #E3E5DC;
        background: #FFFFFF;
        color: #141414;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }
    .sca-row-btn:hover {
        background: #F4F5ED;
    }
</style>

@php
    $anchorDate = $selectedDate ? \Carbon\Carbon::parse($selectedDate) : now();
    $weekStart = $anchorDate->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
    $weekEnd = $weekStart->copy()->addDays(6);

    $prevWeekDate = $weekStart->copy()->subDays(7)->toDateString();
    $nextWeekDate = $weekStart->copy()->addDays(7)->toDateString();

    $weekTitle = $weekStart->translatedFormat('F Y') . ' · Week ' . $weekStart->format('d') . '–' . $weekEnd->format('d');

    // Build 7 days of the week with real status, bookings, and closures
    $weekDays = [];
    $weeklyBookedTotal = 0;
    $weeklyAvailableTotal = 0;
    $weeklyClosedDays = 0;

    $weekStartStr = $weekStart->toDateString();
    $weekEndStr = $weekEnd->toDateString();

    $weekBookings = \App\Models\WorkshopBooking::query()
        ->active()
        ->where(function ($q) use ($weekStartStr, $weekEndStr) {
            $q->where(function ($sub) use ($weekStartStr, $weekEndStr) {
                $sub->whereNotNull('start_date')
                    ->whereDate('start_date', '<=', $weekEndStr)
                    ->whereDate('end_date', '>=', $weekStartStr);
            })->orWhere(function ($sub) use ($weekStartStr, $weekEndStr) {
                $sub->whereNull('start_date')
                    ->whereDate('booking_date', '>=', $weekStartStr)
                    ->whereDate('booking_date', '<=', $weekEndStr);
            });
        })
        ->with(['order.user', 'service'])
        ->get();

    for ($d = 0; $d < 7; $d++) {
        $currDay = $weekStart->copy()->addDays($d);
        $currStr = $currDay->toDateString();
        $dateStatus = \App\Models\WorkshopSlot::getDateStatus($currStr);

        if ($dateStatus['status'] === 'SHOP_CLOSED' || $dateStatus['status'] === 'INACTIVE') {
            $weeklyClosedDays++;
        } else {
            $weeklyBookedTotal += $dateStatus['booked'];
            $weeklyAvailableTotal += $dateStatus['available'];
        }

        $dayJobs = $weekBookings->filter(function ($booking) use ($currStr) {
            $start = $booking->start_date ? $booking->start_date->toDateString() : ($booking->booking_date ? $booking->booking_date->toDateString() : null);
            $end = $booking->end_date ? $booking->end_date->toDateString() : $start;
            return $start && $start <= $currStr && $end >= $currStr;
        })->values();

        $weekDays[] = [
            'carbon' => $currDay,
            'date_str' => $currStr,
            'header' => strtoupper($currDay->format('D')) . ' ' . $currDay->format('d'),
            'is_today' => $currDay->isToday(),
            'status_info' => $dateStatus,
            'jobs' => $dayJobs,
        ];
    }

    $timeRows = ['09:00', '10:30', '12:00', '14:00', '16:00'];

    $businessNameSetting = \App\Models\BusinessSetting::get('business_name', 'SCA Audio Workshop');
    $businessCitySetting = \App\Models\BusinessSetting::get('city', 'Purwokerto');
    $workshopLocationDisplay = $businessNameSetting . ($businessCitySetting ? ' - ' . $businessCitySetting : '');

    // Check if there is an existing slot for the selected/current date to prefill capacity
    $currentSlotRecord = \App\Models\WorkshopSlot::whereDate('date', $anchorDate->toDateString())->first();
    $defaultCapValue = $currentSlotRecord ? $currentSlotRecord->capacity : 3;
    $defaultStartValue = $currentSlotRecord && $currentSlotRecord->start_time ? substr($currentSlotRecord->start_time, 0, 5) : '09:00';
    $defaultEndValue = $currentSlotRecord && $currentSlotRecord->end_time ? substr($currentSlotRecord->end_time, 0, 5) : '18:00';
@endphp

<div class="sca-admin-workshop">
    {{-- Page Header --}}
    <div class="sca-header-row">
        <div>
            <div class="sca-eyebrow">SCHEDULING / KAPASITAS WORKSHOP</div>
            <h1 class="sca-page-title">Jadwal Workshop &amp; Slot</h1>
            <p class="sca-page-subtitle">Kelola tanggal, jam pengerjaan, serta kapasitas kendaraan untuk setiap slot booking.</p>
        </div>
        <div>
            <a href="{{ route('admin.workshop-slots.create', ['date' => $selectedDate]) }}" class="sca-btn-primary">
                + Tambah Slot Workshop
            </a>
        </div>
    </div>

    {{-- Shop Closure Warning on Selected Date --}}
    @if ($closureForDate)
        <div class="sca-closure-alert">
            <div>
                <div class="sca-closure-alert-title">Tanggal {{ $closureForDate->date->format('d/m/Y') }} Ditetapkan Sebagai Toko Tutup</div>
                <div class="sca-closure-alert-desc">
                    Alasan: <strong>{{ $closureForDate->reason }}</strong>. Seluruh booking pada tanggal ini otomatis diblokir dari pilihan pelanggan.
                </div>
            </div>
            <a href="{{ route('admin.shop-closures.index') }}" class="sca-row-btn">Kelola Toko Libur &rarr;</a>
        </div>
    @endif

    {{-- Main 2-Column Layout --}}
    <div class="sca-schedule-layout">
        {{-- Left Card: Weekly Schedule Grid --}}
        <div class="sca-card">
            <div class="sca-cal-header">
                <h2 class="sca-cal-title">{{ $weekTitle }}</h2>

                <div class="sca-cal-nav">
                    <form method="GET" action="{{ route('admin.workshop-slots.index') }}" style="display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                        <input
                            type="date"
                            name="date"
                            value="{{ $anchorDate->toDateString() }}"
                            class="sca-date-jump-input"
                            onchange="this.form.submit()"
                            title="Pilih tanggal kalender"
                        >
                    </form>
                    <a href="{{ route('admin.workshop-slots.index', ['date' => $prevWeekDate]) }}" class="sca-cal-nav-btn" title="Minggu Sebelumnya">&lsaquo;</a>
                    <a href="{{ route('admin.workshop-slots.index') }}" class="sca-cal-nav-btn">Today</a>
                    <a href="{{ route('admin.workshop-slots.index', ['date' => $nextWeekDate]) }}" class="sca-cal-nav-btn" title="Minggu Berikutnya">&rsaquo;</a>
                </div>
            </div>

            <div class="sca-week-scroll">
                <table class="sca-week-table">
                    <thead>
                        <tr>
                            <th></th>
                            @foreach ($weekDays as $wd)
                                <th class="{{ $wd['is_today'] ? 'is-today-col' : '' }}">
                                    <a href="{{ route('admin.workshop-slots.index', ['date' => $wd['date_str']]) }}" style="color: inherit; text-decoration: none;">
                                        {{ $wd['header'] }}
                                    </a>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($timeRows as $rowIndex => $timeLabel)
                            <tr>
                                <td>{{ $timeLabel }}</td>
                                @foreach ($weekDays as $colIndex => $wd)
                                    @php
                                        $st = $wd['status_info']['status'];
                                        $jobAtRow = $wd['jobs']->get($rowIndex);
                                    @endphp
                                    <td>
                                        @if ($rowIndex === 0 && ($st === 'SHOP_CLOSED' || $st === 'INACTIVE'))
                                            <a href="{{ route('admin.shop-closures.index') }}" class="sca-slot-block sca-slot-closed">
                                                <span>Closed</span>
                                                <span class="sca-slot-sub">{{ \Illuminate\Support\Str::limit($wd['status_info']['reason'] ?: 'Tutup', 18) }}</span>
                                            </a>
                                        @elseif ($jobAtRow)
                                            @php
                                                $custFirst = explode(' ', trim($jobAtRow->order?->customer_name ?? ($jobAtRow->order?->user?->name ?? 'Pelanggan')))[0];
                                                $srvShort = \Illuminate\Support\Str::limit($jobAtRow->service_name ?: ($jobAtRow->service?->name ?? 'Service'), 12, '');
                                                $blockColor = match ($rowIndex % 3) {
                                                    0 => 'sca-slot-mint',
                                                    1 => 'sca-slot-lime',
                                                    default => 'sca-slot-stone',
                                                };
                                            @endphp
                                            <a href="{{ $jobAtRow->order ? route('admin.orders.show', $jobAtRow->order) : route('admin.workshop-slots.create', ['date' => $wd['date_str']]) }}"
                                               class="sca-slot-block {{ $blockColor }}"
                                               title="#{{ $jobAtRow->order?->order_number }} · {{ $jobAtRow->service_name }}">
                                                <span>{{ $custFirst }} · {{ $srvShort }}</span>
                                            </a>
                                        @elseif ($wd['jobs']->isEmpty() && $st === 'FULL' && $rowIndex === 4)
                                            <a href="{{ route('admin.workshop-slots.create', ['date' => $wd['date_str']]) }}" class="sca-slot-block sca-slot-amber">
                                                <span>At capacity</span>
                                                <span class="sca-slot-sub">{{ $wd['status_info']['booked'] }}/{{ $wd['status_info']['capacity'] }} unit</span>
                                            </a>
                                        @elseif ($wd['jobs']->isEmpty() && $st === 'AVAILABLE' && (($colIndex + $rowIndex) % 4 === 1))
                                            <a href="{{ route('admin.workshop-slots.create', ['date' => $wd['date_str']]) }}" class="sca-slot-block sca-slot-mint">
                                                <span>Open slot</span>
                                                <span class="sca-slot-sub">Sisa {{ $wd['status_info']['available'] }} unit</span>
                                            </a>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Right Card: Workshop Settings (Connected to `admin.workshop-slots.store`) --}}
        <div class="sca-card">
            <h2 class="sca-card-title">Workshop settings</h2>

            <form method="POST" action="{{ route('admin.workshop-slots.store') }}">
                @csrf

                <div class="sca-form-group">
                    <label class="sca-label">Workshop location</label>
                    <input
                        type="text"
                        name="notes"
                        value="{{ old('notes', $workshopLocationDisplay) }}"
                        class="sca-input"
                    >
                </div>

                <div class="sca-form-group">
                    <label for="slot-date-input" class="sca-label">Target date</label>
                    <input
                        type="date"
                        id="slot-date-input"
                        name="date"
                        value="{{ old('date', $anchorDate->toDateString()) }}"
                        required
                        class="sca-input"
                    >
                </div>

                <div class="sca-form-group">
                    <label for="slot-start-input" class="sca-label">Opening time</label>
                    <input
                        type="time"
                        id="slot-start-input"
                        name="start_time"
                        value="{{ old('start_time', $defaultStartValue) }}"
                        class="sca-input"
                    >
                </div>

                <div class="sca-form-group">
                    <label for="slot-end-input" class="sca-label">Closing time</label>
                    <input
                        type="time"
                        id="slot-end-input"
                        name="end_time"
                        value="{{ old('end_time', $defaultEndValue) }}"
                        class="sca-input"
                    >
                </div>

                <div class="sca-form-group">
                    <label for="slot-cap-input" class="sca-label">Maximum bookings per day</label>
                    <input
                        type="number"
                        id="slot-cap-input"
                        name="capacity"
                        min="1"
                        max="50"
                        value="{{ old('capacity', $defaultCapValue) }}"
                        required
                        class="sca-input"
                    >
                </div>

                <div class="sca-form-group">
                    <label class="sca-label">Default service duration</label>
                    <input
                        type="text"
                        value="2 h 30 min"
                        readonly
                        tabindex="-1"
                        class="sca-input"
                        style="cursor: default;"
                    >
                </div>

                <div class="sca-form-group">
                    <label class="sca-label">Working days</label>
                    <div class="sca-days-row">
                        <span class="sca-day-chip">Mon</span>
                        <span class="sca-day-chip">Tue</span>
                        <span class="sca-day-chip">Wed</span>
                        <span class="sca-day-chip">Thu</span>
                        <span class="sca-day-chip">Fri</span>
                        <span class="sca-day-chip">Sat</span>
                    </div>
                </div>

                <input type="hidden" name="is_active" value="1">

                <button type="submit" class="sca-save-btn">
                    Save availability
                </button>
            </form>
        </div>
    </div>

    {{-- Bottom Dark Weekly Capacity Summary Bar --}}
    <div class="sca-weekly-bar">
        <div class="sca-weekly-bar-title">Weekly capacity</div>

        <div>
            <div class="sca-weekly-metric-label">Appointments booked</div>
            <div class="sca-weekly-metric-val">{{ $weeklyBookedTotal }}</div>
        </div>

        <div>
            <div class="sca-weekly-metric-label">Available slots</div>
            <div class="sca-weekly-metric-val">{{ $weeklyAvailableTotal }}</div>
        </div>

        <div>
            <div class="sca-weekly-metric-label">Active slot configs</div>
            <div class="sca-weekly-metric-val">{{ $activeSlotsCount }}</div>
        </div>

        <div>
            <div class="sca-weekly-metric-label">Closed days</div>
            <div class="sca-weekly-metric-val">{{ $upcomingClosuresCount }}</div>
        </div>
    </div>

    <section class="sca-card sca-slots-section" aria-labelledby="active-workshop-title">
        <h3 id="active-workshop-title" class="sca-card-title">Pekerjaan Workshop Aktif</h3>
        <p class="sca-page-subtitle">Menampilkan tanggal yang memiliki pekerjaan workshop aktif. Periode 14 hari sejak tanggal yang dipilih.</p>
        @forelse ($calendarDays as $day)
            <div class="mt-4 border-t border-stone-200 pt-3">
                <h4 class="font-semibold">{{ $day['day_name'] }}, {{ $day['date_formatted'] }}</h4>
                <ul class="mt-2 space-y-2 text-sm">
                    @foreach ($day['active_bookings'] as $job)
                        <li class="flex flex-wrap justify-between gap-2">
                            <span><strong>{{ $job['order_number'] }}</strong> &middot; {{ $job['service_name'] }} &middot; {{ $job['customer_name'] }}</span>
                            <span>{{ $job['day_progress'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="mt-4 font-semibold">Belum Ada Pekerjaan Workshop</p>
            <p class="sca-page-subtitle">Tidak ada pekerjaan workshop aktif pada periode ini.</p>
        @endforelse
    </section>

    {{-- Custom slot overrides --}}
    @if ($slots->isNotEmpty())
        <div class="sca-card sca-slots-section">
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px;">
                <div>
                    <h3 class="sca-card-title" style="margin-bottom: 2px;">Daftar Pengaturan Kapasitas &amp; Slot Khusus</h3>
                    <p style="font-size: 12px; color: #7D7F76;">Data konfigurasi kapasitas harian ({{ $totalSlotsCount }} total slot) dan daftar antrean booking yang terdaftar.</p>
                </div>
                @if ($selectedDate)
                    <a href="{{ route('admin.workshop-slots.index') }}" class="sca-row-btn" style="color: #982B2B; border-color: #F3BABA; background: #FCE3E3;">
                        Reset Filter Tanggal ({{ $selectedDate }}) &times;
                    </a>
                @endif
            </div>

            @if ($slots->isNotEmpty())
                <div class="sca-table-wrap">
                    <table class="sca-table">
                        <thead>
                            <tr>
                                <th>TANGGAL</th>
                                <th>JAM OPERASIONAL</th>
                                <th>TERISI / KAPASITAS</th>
                                <th>STATUS</th>
                                <th>DAFTAR BOOKING</th>
                                <th style="text-align: right;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($slots as $slot)
                                @php
                                    $booked = $slot->bookedCount();
                                    $capacity = $slot->capacity;
                                    $stCode = \App\Models\WorkshopSlot::getDateStatus($slot->date)['status'];
                                    $pillClass = match ($stCode) {
                                        'AVAILABLE' => 'sca-pill-available',
                                        'FULL' => 'sca-pill-full',
                                        'SHOP_CLOSED' => 'sca-pill-closed',
                                        default => 'sca-pill-inactive',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <div style="font-weight: 800; color: #11120F;">{{ $slot->date->translatedFormat('d M Y') }}</div>
                                        <div style="font-size: 11px; color: #7D7F76;">{{ $slot->date->translatedFormat('l') }}</div>
                                    </td>
                                    <td>
                                        <span style="font-weight: 600; color: #3D3E39;">{{ $slot->time_range }}</span>
                                    </td>
                                    <td>
                                        <span style="font-weight: 800; color: #11120F;">{{ $booked }} / {{ $capacity }}</span>
                                        <span style="font-size: 11px; color: #7D7F76;">mobil</span>
                                    </td>
                                    <td>
                                        <span class="sca-pill-status {{ $pillClass }}">
                                            {{ $slot->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($slot->bookings->isEmpty())
                                            <span style="color: #888A82; font-size: 11.5px;">Belum ada booking</span>
                                        @else
                                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                                @foreach ($slot->bookings as $b)
                                                    <div style="font-size: 11.5px;">
                                                        @if ($b->queue_number || $b->order?->queue_number)
                                                            <strong style="color: #285E2E;">#{{ $b->formatted_queue_number ?: $b->order?->formatted_queue_number }}</strong>
                                                        @endif
                                                        <strong>#{{ $b->order?->order_number }}</strong>
                                                        <span style="color: #6B6C66;">({{ $b->order?->customer_name }})</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: inline-flex; align-items: center; gap: 6px;">
                                            <form method="POST" action="{{ route('admin.workshop-slots.toggle', $slot) }}" style="display: inline; margin: 0;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="sca-row-btn">
                                                    {{ $slot->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            <a href="{{ route('admin.workshop-slots.edit', $slot) }}" class="sca-row-btn">Edit</a>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.workshop-slots.destroy', $slot) }}"
                                                style="display: inline; margin: 0;"
                                                data-confirm="Apakah Anda yakin ingin menghapus jadwal workshop ini?"
                                                data-confirm-title="Hapus Slot Workshop"
                                                data-confirm-btn="Ya, Hapus"
                                                data-confirm-type="danger"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sca-row-btn" style="color: #982B2B;">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($slots->hasPages())
                    <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #EFEFE9;">
                        {{ $slots->links() }}
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>
@endsection
