<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use App\Models\Customer;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $totalCameras = Camera::count();
        $availableCameras = Camera::where('status', 'available')->count();
        $rentedCameras = Camera::where('status', 'rented')->count();
        $totalCustomers = Customer::count();
        $ongoingRentals = Rental::where('status', 'ongoing')->count();
        $completedRentals = Rental::where('status', 'completed')->count();
        $totalRevenue = Rental::where('status', 'completed')->sum('total_price');

        $ongoingQuery = Rental::with(['camera', 'customer'])
            ->where('status', 'ongoing');

        if ($request->filled('search_ongoing')) {
            $search = $request->search_ongoing;
            $ongoingQuery->where(function($q) use ($search) {
                $q->whereHas('camera', function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('customer', function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                });
            });
        }

        $completedQuery = Rental::with(['camera', 'customer'])
            ->where('status', 'completed');

        if ($request->filled('search_completed')) {
            $search = $request->search_completed;
            $completedQuery->where(function($q) use ($search) {
                $q->whereHas('camera', function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('customer', function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                });
            });
        }

        $ongoingRentalsList = $ongoingQuery->latest()->get();
        $completedRentalsList = $completedQuery->latest()->take(10)->get();

        return view('dashboard', compact(
            'totalCameras',
            'availableCameras',
            'rentedCameras',
            'totalCustomers',
            'ongoingRentals',
            'completedRentals',
            'totalRevenue',
            'ongoingRentalsList',
            'completedRentalsList'
        ));
    }
}
