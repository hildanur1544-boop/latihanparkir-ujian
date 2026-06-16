@extends('layouts.app')

@section('title', 'Transactions')

@section('styles')
    <style>
        .page-header-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-radius: 24px;
            padding: 22px 28px;
            box-shadow: 0 16px 48px rgba(15, 23, 42, 0.08);
            margin-bottom: 28px;
            gap: 16px;
        }

        .page-header-left {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .page-breadcrumb {
            color: #8b8b8b;
            font-size: 13px;
        }

        .page-breadcrumb strong {
            color: #333;
        }

        .page-title-main {
            font-size: 28px;
            font-weight: 700;
            color: #e91e63;
        }

        .page-header-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .page-action-btn {
            background: linear-gradient(135deg, #e91e63 0%, #d500f9 100%);
            border: none;
            color: white;
            padding: 12px 22px;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 12px 26px rgba(233, 30, 99, 0.24);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .page-action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 32px rgba(233, 30, 99, 0.28);
        }

        .signout-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #333;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 14px;
            background: #f8f8f8;
            border: 1px solid #e7e7e7;
        }

        .signout-btn i {
            font-size: 14px;
        }

        .cards-row {
            display: flex;
            gap: 18px;
            overflow-x: auto;
            padding-bottom: 8px;
            margin-bottom: 28px;
            flex-wrap: nowrap;
        }

        .clock-card {
            background: linear-gradient(135deg, #222f70 0%, #14235b 100%);
            border-radius: 24px;
            padding: 26px 22px;
            color: white;
            min-width: 240px;
            box-shadow: 0 20px 48px rgba(20, 35, 91, 0.18);
            position: relative;
            overflow: hidden;
        }

        .clock-card::before {
            content: '';
            position: absolute;
            right: -30px;
            top: -20px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .clock-date,
        .clock-date-full {
            margin-bottom: 6px;
        }

        .clock-date {
            font-size: 14px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
        }

        .clock-date-full {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.75);
        }

        .clock-time {
            font-size: 36px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 14px;
        }

        .location-card {
            background: white;
            border-radius: 24px;
            padding: 20px 18px;
            min-width: 200px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .location-card.active,
        .location-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 32px rgba(15, 23, 42, 0.12);
        }

        .location-card.active::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(180deg, #e91e63, #d500f9);
            border-top-left-radius: 24px;
            border-bottom-left-radius: 24px;
        }

        .location-icon-wrapper {
            width: 56px;
            height: 56px;
            background: #e91e63;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            font-size: 24px;
            color: white;
        }

        .location-name {
            font-weight: 800;
            font-size: 15px;
            margin-bottom: 12px;
            color: #1f2937;
            text-transform: capitalize;
        }

        .location-counts {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            color: #344054;
            font-size: 12px;
        }

        .count-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
        }

        .count-item .fa {
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 24px;
            margin-bottom: 0;
        }

        @media (max-width: 1200px) {
            .form-grid {
                grid-template-columns: 2fr 1fr;
            }
        }

        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-section {
            background: white;
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            position: relative;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }

        .form-title-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-title {
            font-weight: 800;
            font-size: 24px;
            color: #e91e63;
        }

        .form-subtitle {
            color: #6b7280;
            font-size: 14px;
        }

        .form-header-button {
            background: #1a237e;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(26, 35, 126, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .form-header-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(26, 35, 126, 0.24);
        }

        .input-row {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-bottom: 18px;
        }

        .form-input {
            width: 100%;
            padding: 20px 18px;
            border: 2px solid #f3c1e2;
            border-radius: 18px;
            font-size: 15px;
            color: #111827;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            min-height: 72px;
        }

        .form-input::placeholder {
            color: #d63384;
            opacity: 0.75;
        }

        .form-input:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 0 6px rgba(233, 30, 99, 0.08);
        }

        .hidden-inputs {
            display: none;
        }

        .tickets-section {
            background: white;
            border-radius: 28px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            min-height: 360px;
        }

        .tickets-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .tickets-title {
            font-weight: 700;
            font-size: 18px;
            color: #1f2937;
        }

        .view-all-btn {
            background: transparent;
            color: #e91e63;
            border: 1.5px solid #e91e63;
            padding: 10px 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 12px;
            text-decoration: none;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .view-all-btn:hover {
            background: #e91e63;
            color: white;
        }

        .empty-ticket {
            color: #9ca3af;
            text-align: center;
            margin-top: 80px;
            line-height: 1.8;
        }
    </style>
@endsection

@section('content')
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-breadcrumb"><span style="color:#999">Pages</span> / <strong>Transaction</strong></div>
            <div class="page-title-main">Transaction</div>
        </div>
        <div class="page-header-right">
            <button type="button" class="page-action-btn" id="pageEnterBtn">+ ENTER VEHICLE</button>
            <a href="#" class="signout-btn"><i class="fas fa-user"></i> Sign Out</a>
        </div>
    </div>

    <div class="cards-row">
        <div class="clock-card">
            @php
                $now = \Carbon\Carbon::now();
                $dayName = $now->translatedFormat('l');
                $dateFormat = $now->translatedFormat('d F Y');
                $time = $now->format('H : i : s');
            @endphp
            <div class="clock-date">{{ ucfirst($dayName) }}</div>
            <div class="clock-date-full">{{ $dateFormat }}</div>
            <div class="clock-time"><span id="clock-display">{{ $time }}</span></div>
        </div>

        @foreach($locations as $location)
            @php
                $locTransactions = $transactions->where('id_lokasi', $location->id);
                $motor = $locTransactions->filter(fn($t) => in_array(optional($t->vehicleType)->jenis, ['motor', 'motorcycle']))->count();
                $car = $locTransactions->filter(fn($t) => in_array(optional($t->vehicleType)->jenis, ['car', 'automobile']))->count();
                $truck = $locTransactions->filter(fn($t) => in_array(optional($t->vehicleType)->jenis, ['truck', 'trucks']))->count();
                $other = $locTransactions->filter(fn($t) => optional($t->vehicleType)->jenis == 'other')->count();
            @endphp
            <div class="location-card" data-location-id="{{ $location->id }}" data-location-name="{{ $location->location_name }}">
                <div class="location-icon-wrapper">
                    <i class="fas fa-building"></i>
                </div>
                <div class="location-name">{{ $location->location_name }}</div>
                <div class="location-counts">
                    <div class="count-item">
                        <i class="fas fa-motorcycle" style="color:#22c55e"></i>
                        <span>{{ $motor }}</span>
                    </div>
                    <div class="count-item">
                        <i class="fas fa-car" style="color:#ef4444"></i>
                        <span>{{ $car }}</span>
                    </div>
                    <div class="count-item">
                        <i class="fas fa-truck" style="color:#0ea5e9"></i>
                        <span>{{ $truck }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="form-grid">
        <div class="form-section">
            <div class="form-header">
                <div class="form-title-group">
                    <div class="form-title">Transaction Input Form</div>
                    <div class="form-subtitle" id="selectedLocationLabel">Select a location card above to start</div>
                </div>
                <button type="submit" form="transactionForm" class="form-header-button">+ EXIT VEHICLE</button>
            </div>

            <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
                @csrf
                <div class="input-row">
                    <input type="text" name="no_tiket" placeholder="Ticket Number" class="form-input" required>
                    <input type="text" name="no_polisi" placeholder="Police Number" class="form-input" required>
                </div>

                <div class="hidden-inputs">
                    <input type="hidden" name="id_lokasi" id="id_lokasi" value="{{ $locations->first()->id ?? '' }}">
                    <input type="hidden" name="id_jenis" id="id_jenis" value="{{ $vehicleTypes->first()->id ?? '' }}">
                    <input type="hidden" name="masuk" id="masuk" value="{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i') }}">
                    <input type="hidden" name="keluar" id="keluar" value="{{ \Carbon\Carbon::now()->addMinute()->format('Y-m-d\TH:i') }}">
                </div>
            </form>
        </div>

        <div class="tickets-section">
            <div class="tickets-header">
                <div class="tickets-title">Tickets</div>
                <a href="#" class="view-all-btn">VIEW ALL</a>
            </div>
            <div class="empty-ticket">No active tickets</div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const display = hours + ' : ' + minutes + ' : ' + seconds;
            const el = document.getElementById('clock-display');
            if (el) el.textContent = display;
        }

        updateClock();
        setInterval(updateClock, 1000);

        document.querySelectorAll('.location-card').forEach(card => {
            card.addEventListener('click', function () {
                document.querySelectorAll('.location-card').forEach(item => item.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('id_lokasi').value = this.dataset.locationId;
                document.getElementById('selectedLocationLabel').textContent = 'Selected: ' + this.dataset.locationName;
            });
        });

        document.getElementById('pageEnterBtn')?.addEventListener('click', function () {
            document.getElementById('transactionForm')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    </script>
@endsection