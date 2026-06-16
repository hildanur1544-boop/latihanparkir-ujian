@extends('layouts.app')

@section('title', 'Location')

@section('content')
    <div class="breadcrumb-section">
        <div>
            <span class="breadcrumb-text"><span style="color: #999;">Pages</span> / <strong>Location</strong></span>
        </div>
    </div>
    <div class="page-title"> Location</div>
    <div class="search-add-section">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Type here...">
        </div>
        <a href="{{ route('locations.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> ADD NEW LOCATION
        </a>
    </div>
    <div class="table-card">
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 5%">NO.</th>
                        <th>LOCATION NAME</th>
                        <th style="width: 12%">MAX MOTORCYCLE</th>
                        <th style="width: 12%">MAX CAR</th>
                        <th style="width: 15%">MAX TRUCK/BUS/OTHER</th>
                        <th style="width: 15%">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locations as $location)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $location->location_name }}</strong></td>
                            <td>{{ $location->max_motorcycle }}</td>
                            <td>{{ $location->max_car }}</td>
                            <td>{{ $location->max_other }}</td>
                            <td>
                                <div class="btn-group-actions">
                                    <a href="{{ route('locations.edit', $location->id) }}" class="btn-edit">EDIT</a>
                                    <form action="{{ route('locations.destroy', $location->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Are you sure?')">DELETE</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #999;">
                                <p>No locations found. <a href="{{ route('locations.create') }}">Create one now</a></p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
