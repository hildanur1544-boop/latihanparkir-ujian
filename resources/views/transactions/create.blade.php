@extends('layouts.app')

@section('title', 'Create Transaction')

@section('styles')
    <style>
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 30px;
            max-width: 700px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-submit {
            background: #e91e63;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: #c2185b;
        }

        .btn-cancel {
            background: #f0f0f0;
            color: #333;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cancel:hover {
            background: #e0e0e0;
        }

        .form-title {
            font-size: 24px;
            font-weight: 600;
            color: #e91e63;
            margin-bottom: 30px;
        }

        .form-error {
            color: #f44336;
            font-size: 12px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="breadcrumb-section">
        <div>
            <span class="breadcrumb-text"><span style="color: #999;">Pages</span> / <span style="color: #999;">Transaction</span> / <strong>Create</strong></span>
        </div>
    </div>

    <div class="form-title"> Add New Transaction</div>

    <div class="form-card">
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            
            <div class="form-row">
                <div class="form-group">
                    <label for="id_lokasi">Location *</label>
                    <select id="id_lokasi" name="id_lokasi" required>
                        <option value="">-- Select Location --</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ old('id_lokasi') == $location->id ? 'selected' : '' }}>
                                {{ $location->location_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_lokasi')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_jenis">Vehicle Type *</label>
                    <select id="id_jenis" name="id_jenis" required>
                        <option value="">-- Select Vehicle Type --</option>
                        @foreach($vehicleTypes as $vehicleType)
                            <option value="{{ $vehicleType->id }}" {{ old('id_jenis') == $vehicleType->id ? 'selected' : '' }}>
                                {{ ucfirst($vehicleType->jenis) }} (Rp {{ number_format($vehicleType->max_perhari, 0, ',', '.') }}/day)
                            </option>
                        @endforeach
                    </select>
                    @error('id_jenis')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="no_tiket">Ticket Number *</label>
                    <input type="text" id="no_tiket" name="no_tiket" value="{{ old('no_tiket') }}" required>
                    @error('no_tiket')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_polisi">License Plate *</label>
                    <input type="text" id="no_polisi" name="no_polisi" value="{{ old('no_polisi') }}" required>
                    @error('no_polisi')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="masuk">Check In *</label>
                    <input type="datetime-local" id="masuk" name="masuk" value="{{ old('masuk') }}" required>
                    @error('masuk')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="keluar">Check Out *</label>
                    <input type="datetime-local" id="keluar" name="keluar" value="{{ old('keluar') }}" required>
                    @error('keluar')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit"> Save Transaction</button>
                <a href="{{ route('transactions.index') }}" class="btn-cancel"> Cancel</a>
            </div>
        </form>
    </div>
@endsection
