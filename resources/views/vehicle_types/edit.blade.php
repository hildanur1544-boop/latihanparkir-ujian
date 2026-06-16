@extends('layouts.app')

@section('title', 'Edit Vehicle Type')

@section('styles')
    <style>
        .form-card {
            background: white;
            border-radius: 28px;
            padding: 34px;
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.09);
        }

        .form-card h2 {
            font-size: 28px;
            font-weight: 800;
            color: #e91e63;
            margin-bottom: 8px;
        }

        .form-card p {
            color: #6b7280;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #4b5563;
            font-weight: 600;
        }

        .form-control-custom {
            width: 100%;
            padding: 18px 20px;
            border: 1px solid #e9d5ec;
            border-radius: 16px;
            background: #faf5ff;
            color: #111827;
            font-size: 15px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 0 6px rgba(233, 30, 99, 0.1);
        }

        .button-row {
            display: flex;
            gap: 16px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn-cancel,
        .btn-save {
            border-radius: 14px;
            padding: 14px 24px;
            font-weight: 700;
            font-size: 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-cancel {
            background: #1f2937;
            color: white;
        }

        .btn-save {
            background: linear-gradient(135deg, #e91e63 0%, #d500f9 100%);
            color: white;
        }

        .btn-cancel:hover,
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 28px rgba(0, 0, 0, 0.12);
        }
    </style>
@endsection

@section('content')
    <div class="breadcrumb-section">
        <div class="breadcrumb-text"><span style="color:#999">Pages</span> / <strong>Vehicle Type</strong></div>
    </div>

    <div class="page-title">Vehicle Type</div>

    <div class="form-card">
        <h2>Edit Vehicle Type</h2>
        <p>Update the tariff values for this vehicle type.</p>

        <form action="{{ route('vehicle-types.update', $vehicleType->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="jenis">Vehicle Type</label>
                <select id="jenis" name="jenis" class="form-control-custom" required>
                    <option value="">Select vehicle type</option>
                    <option value="motorcycle" {{ old('jenis', $vehicleType->jenis) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                    <option value="car" {{ old('jenis', $vehicleType->jenis) == 'car' ? 'selected' : '' }}>Car</option>
                    <option value="truck" {{ old('jenis', $vehicleType->jenis) == 'truck' ? 'selected' : '' }}>Truck</option>
                    <option value="other" {{ old('jenis', $vehicleType->jenis) == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('jenis')<div style="color:#dc2626; margin-top:8px;">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="perjam_pertama">First Hour Charges</label>
                <input type="number" id="perjam_pertama" name="perjam_pertama" class="form-control-custom" value="{{ old('perjam_pertama', $vehicleType->perjam_pertama) }}" placeholder="2000" min="0" required>
                @error('perjam_pertama')<div style="color:#dc2626; margin-top:8px;">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="perjam_berikutnya">Next Hourly Charges</label>
                <input type="number" id="perjam_berikutnya" name="perjam_berikutnya" class="form-control-custom" value="{{ old('perjam_berikutnya', $vehicleType->perjam_berikutnya) }}" placeholder="1000" min="0" required>
                @error('perjam_berikutnya')<div style="color:#dc2626; margin-top:8px;">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="max_perhari">Max Cost Per Day</label>
                <input type="number" id="max_perhari" name="max_perhari" class="form-control-custom" value="{{ old('max_perhari', $vehicleType->max_perhari) }}" placeholder="10000" min="0" required>
                @error('max_perhari')<div style="color:#dc2626; margin-top:8px;">{{ $message }}</div>@enderror
            </div>

            <div class="button-row">
                <a href="{{ route('vehicle-types.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-save">Save Vehicle Type</button>
            </div>
        </form>
    </div>
@endsection