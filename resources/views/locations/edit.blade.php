@extends('layouts.app')

@section('title', 'Edit Location')

@section('styles')
    <style>
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 30px;
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 20px;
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
            border-color:  #b16890;;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            color: #999;
            font-size: 12px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-submit {
            background:  #b16890;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background:  #b16890;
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
            color:  #b16890;
            margin-bottom: 30px;
        }

        .form-error {
            color:  #b16890;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
@endsection

@section('content')
    <div class="breadcrumb-section">
        <div>
            <span class="breadcrumb-text"><span style="color: #999;">Pages</span> / <span style="color: #999;">Location</span> / <strong>Edit</strong></span>
        </div>
    </div>
    <div class="form-title">Edit Location</div>
    <div class="form-card">
        <form action="{{ route('locations.update', $location->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="location_name">Location Name *</label>
                <input type="text" id="location_name" name="location_name" value="{{ old('location_name', $location->location_name) }}" required>
                @error('location_name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="max_motorcycle">Max Motorcycle *</label>
                <input type="number" id="max_motorcycle" name="max_motorcycle" value="{{ old('max_motorcycle', $location->max_motorcycle) }}" min="0" required>
                @error('max_motorcycle')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="max_car">Max Car *</label>
                <input type="number" id="max_car" name="max_car" value="{{ old('max_car', $location->max_car) }}" min="0" required>
                @error('max_car')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="max_other">Max Truck/Bus/Other *</label>
                <input type="number" id="max_other" name="max_other" value="{{ old('max_other', $location->max_other) }}" min="0" required>
                @error('max_other')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit"> Update Location</button>
                <a href="{{ route('locations.index') }}" class="btn-cancel"> Cancel</a>
            </div>
        </form>
    </div>
@endsection
