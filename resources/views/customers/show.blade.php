@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Customer Details</h1>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-gray-600 font-semibold">ID:</p>
            <p class="text-gray-800">{{ $customer->id }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Name:</p>
            <p class="text-gray-800">{{ $customer->name }}</p>
        </div>
        <div>
            <p class="text-gray-600 font-semibold">Phone:</p>
            <p class="text-gray-800">{{ $customer->phone }}</p>
        </div>
        <div class="col-span-2">
            <p class="text-gray-600 font-semibold">Address:</p>
            <p class="text-gray-800">{{ $customer->address }}</p>
        </div>
    </div>

    <div class="mt-6 flex space-x-4">
        <a href="{{ route('customers.edit', $customer) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Edit
        </a>
        <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
    </div>
</div>
@endsection
