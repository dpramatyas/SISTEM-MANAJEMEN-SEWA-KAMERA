@extends('layouts.app')

@section('title', 'Create New Rental')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Create New Rental</h1>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('rentals.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="camera_id" class="block text-gray-700 text-sm font-bold mb-2">Camera</label>
            <select name="camera_id" id="camera_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('camera_id') border-red-500 @enderror" required>
                <option value="">Select a camera</option>
                @foreach($cameras as $camera)
                    <option value="{{ $camera->id }}" {{ (old('camera_id', $selectedCameraId ?? '') == $camera->id) ? 'selected' : '' }}>
                        {{ $camera->name }} - {{ $camera->brand }} ({{ $camera->type }}) - Rp {{ number_format($camera->price_per_day, 0, ',', '.') }}/hari
                    </option>
                @endforeach
            </select>
            @error('camera_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="customer_id" class="block text-gray-700 text-sm font-bold mb-2">Customer</label>
            <select name="customer_id" id="customer_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('customer_id') border-red-500 @enderror" required>
                <option value="">Select a customer</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }} - {{ $customer->phone }}
                    </option>
                @endforeach
            </select>
            @error('customer_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="rental_date" class="block text-gray-700 text-sm font-bold mb-2">Rental Date</label>
            <input type="date" name="rental_date" id="rental_date" value="{{ old('rental_date') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('rental_date') border-red-500 @enderror" required>
            @error('rental_date')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="return_date" class="block text-gray-700 text-sm font-bold mb-2">Return Date</label>
            <input type="date" name="return_date" id="return_date" value="{{ old('return_date') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('return_date') border-red-500 @enderror" required>
            @error('return_date')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Create Rental
            </button>
            <a href="{{ route('rentals.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection
