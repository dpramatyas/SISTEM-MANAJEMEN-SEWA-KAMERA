@extends('layouts.app')

@section('title', 'Rental Details')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Rental Details</h1>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-gray-600 font-semibold">ID:</p>
            <p class="text-gray-800">{{ $rental->id }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Status:</p>
            @if($rental->status === 'ongoing')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                    Ongoing
                </span>
            @else
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                    Completed
                </span>
            @endif
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Camera:</p>
            <p class="text-gray-800">{{ $rental->camera->name }} ({{ $rental->camera->brand }})</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Customer:</p>
            <p class="text-gray-800">{{ $rental->customer->name }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Customer Phone:</p>
            <p class="text-gray-800">{{ $rental->customer->phone }}</p>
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
            <p class="text-gray-800 text-xl font-bold text-green-600">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-6 flex space-x-4">
        @if($rental->status === 'ongoing')
            <a href="{{ route('rentals.edit', $rental) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Complete Rental
            </a>
        @endif
        <a href="{{ route('rentals.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
    </div>
</div>
@endsection
