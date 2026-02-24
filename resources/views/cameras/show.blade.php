@extends('layouts.app')

@section('title', 'Camera Details')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Camera Details</h1>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-gray-600 font-semibold">ID:</p>
            <p class="text-gray-800">{{ $camera->id }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Name:</p>
            <p class="text-gray-800">{{ $camera->name }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Brand:</p>
            <p class="text-gray-800">{{ $camera->brand }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Type:</p>
            <p class="text-gray-800">{{ $camera->type }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Price Per Day:</p>
            <p class="text-gray-800">Rp {{ number_format($camera->price_per_day, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Status:</p>
            @if($camera->status === 'available')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                    Available
                </span>
            @else
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                    Rented
                </span>
            @endif
        </div>
    </div>

    <div class="mt-6 flex space-x-4">
        <a href="{{ route('cameras.edit', $camera) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Edit
        </a>
        <a href="{{ route('cameras.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
    </div>
</div>
@endsection
