@extends('layouts.app')

@section('title', 'Cameras')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Cameras</h1>
    <a href="{{ route('cameras.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
        Add New Camera
    </a>
</div>

<div class="bg-white rounded-lg shadow-md p-4 mb-4">
    <form method="GET" action="{{ route('cameras.index') }}" class="flex gap-4 items-end">
        <div class="flex-1">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
            <input 
                type="text" 
                name="search" 
                id="search" 
                value="{{ request('search') }}"
                placeholder="Search by name, brand, or type..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>
        <div class="w-48">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select 
                name="status" 
                id="status"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="">All Status</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Rented</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded">
                Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('cameras.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Day</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status & Period</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($cameras as $camera)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $camera->id }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $camera->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $camera->brand }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $camera->type }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($camera->price_per_day, 0, ',', '.') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($camera->status === 'available')
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Available
                        </span>
                    @else
                        <div>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Rented
                            </span>
                            @php
                                $activeRental = $camera->rentals->first();
                            @endphp
                            @if($activeRental)
                                <div class="text-xs text-gray-600 mt-1">
                                    <strong>Period:</strong><br>
                                    {{ $activeRental->rental_date->format('d M Y') }}<br>
                                    to {{ $activeRental->return_date->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('cameras.show', $camera) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                    <a href="{{ route('cameras.edit', $camera) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                    @if($camera->status === 'available')
                        <a href="{{ route('rentals.create', ['camera_id' => $camera->id]) }}" class="text-green-600 hover:text-green-900 mr-3 font-semibold">Rent Now</a>
                    @endif
                    <form action="{{ route('cameras.destroy', $camera) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">No cameras found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $cameras->links() }}
</div>
@endsection
