<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRentalRequest;
use App\Http\Requests\UpdateRentalRequest;
use App\Models\Camera;
use App\Models\Customer;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function index(): View
    {
        $rentals = Rental::with(['camera', 'customer'])->latest()->paginate(10);
        return view('rentals.index', compact('rentals'));
    }

    public function create(): View
    {
        $cameras = Camera::where('status', 'available')->get();
        $customers = Customer::all();
        $selectedCameraId = request()->query('camera_id');
        return view('rentals.create', compact('cameras', 'customers', 'selectedCameraId'));
    }

    public function store(StoreRentalRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        $camera = Camera::findOrFail($validated['camera_id']);
        
        $rentalDate = Carbon::parse($validated['rental_date']);
        $returnDate = Carbon::parse($validated['return_date']);
        $days = $rentalDate->diffInDays($returnDate) + 1;
        
        $validated['total_price'] = $days * $camera->price_per_day;
        $validated['status'] = 'ongoing';
        $validated['user_id'] = auth()->id();
        
        Rental::create($validated);
        
        $camera->update(['status' => 'rented']);
        
        return redirect()->route('dashboard')->with('success', 'Rental created successfully.');
    }

    public function show(Rental $rental): View
    {
        $rental->load(['camera', 'customer']);
        return view('rentals.show', compact('rental'));
    }

    public function edit(Rental $rental): View
    {
        return view('rentals.edit', compact('rental'));
    }

    public function update(UpdateRentalRequest $request, Rental $rental): RedirectResponse
    {
        $validated = $request->validated();
        
        if ($validated['status'] === 'completed' && $rental->status === 'ongoing') {
            $rental->camera->update(['status' => 'available']);
        }
        
        $rental->update($validated);
        
        return redirect()->route('dashboard')->with('success', 'Rental completed successfully.');
    }

    public function destroy(Rental $rental): RedirectResponse
    {
        if ($rental->status === 'ongoing') {
            $rental->camera->update(['status' => 'available']);
        }
        
        $rental->delete();
        return redirect()->route('dashboard')->with('success', 'Rental deleted successfully.');
    }

    public function quickRent(Camera $camera): RedirectResponse
    {
        if ($camera->status === 'rented') {
            return back()->with('error', 'Camera is already rented.');
        }

        return redirect()->route('rentals.create', ['camera_id' => $camera->id]);
    }
}