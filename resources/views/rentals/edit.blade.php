@extends('layouts.app')

@section('title', 'Complete Rental')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Complete Rental</h1>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-4">Rental Information</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 font-semibold">Camera:</p>
                <p class="text-gray-800">{{ $rental->camera->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Customer:</p>
                <p class="text-gray-800">{{ $rental->customer->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Rental Date:</p>
                <p class="text-gray-800">{{ $rental->rental_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Return Date:</p>
                <p class="text-gray-800">{{ $rental->return_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Total Price:</p>
                <p class="text-gray-800">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <form action="{{ route('rentals.update', $rental) }}" method="POST">
        @csrf
        @method('PUT')
        
        <input type="hidden" name="status" value="completed">

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Mark as Completed
            </button>
            <a href="{{ route('rentals.index') }}" class="text-gray-600 hover:text-gray-800">Cancel</a>
        </div>
    </form>
</div>
@endsection
