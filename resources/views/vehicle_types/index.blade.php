@extends('layouts.app')

@section('title', 'Vehicle Type')

@section('styles')
    <style>
        .page-header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .page-header-left {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .page-header-right {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .section-card {
            background: white;
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        .section-card h2 {
            font-size: 24px;
            font-weight: 800;
            color: #e91e63;
            margin-bottom: 6px;
        }

        .section-card p {
            color: #6b7280;
            margin-bottom: 20px;
        }

        .btn-new {
            background: linear-gradient(135deg, #e91e63 0%, #d500f9 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 28px rgba(233, 30, 99, 0.25);
        }

        .table-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 48px rgba(15, 23, 42, 0.08);
        }

        .table-card table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-card th,
        .table-card td {
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid #f0f0f5;
        }

        .table-card thead {
            background: #fdf4fb;
        }

        .table-card th {
            color: #d63384;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
        }

        .table-card tbody tr:hover {
            background: #faf7fd;
        }

        .btn-edit,
        .btn-delete {
            border-radius: 12px;
            padding: 8px 14px;
        }

        .btn-delete {
            background: #f44336;
        }
    </style>
@endsection

@section('content')
    <div class="breadcrumb-section">
        <div class="breadcrumb-text"><span style="color:#999">Pages</span> / <strong>Vehicle Type</strong></div>
    </div>

    <div class="page-header-actions">
        <div class="page-header-left">
            <div class="page-title">Vehicle Type</div>
            <div style="color:#6b7280;">Manage the parking tariff structure for each vehicle category.</div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('vehicle-types.create') }}" class="btn-new">+ Add Vehicle Type</a>
        </div>
    </div>

    <div class="section-card">
        <h2>Vehicle Type List</h2>
        <p>Review the current vehicle type charges and update them as needed.</p>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Vehicle Type</th>
                        <th>First Hour Charges</th>
                        <th>Next Hourly Charges</th>
                        <th>Max Cost Per Day</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicleTypes as $index => $vehicleType)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ ucfirst($vehicleType->jenis) }}</td>
                            <td>Rp {{ number_format($vehicleType->perjam_pertama, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($vehicleType->perjam_berikutnya, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($vehicleType->max_perhari, 0, ',', '.') }}</td>
                            <td>
                                <div class="btn-group-actions">
                                    <a href="{{ route('vehicle-types.edit', $vehicleType->id) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('vehicle-types.destroy', $vehicleType->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this vehicle type?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #6b7280; padding: 40px 0;">No vehicle types found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection