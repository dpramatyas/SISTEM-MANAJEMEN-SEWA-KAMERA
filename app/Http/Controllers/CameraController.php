<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCameraRequest;
use App\Http\Requests\UpdateCameraRequest;
use App\Models\Camera;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CameraController extends Controller
{
    public function index(Request $request): View
    {
        $query = Camera::with(['rentals' => function($query) {
            $query->where('status', 'ongoing');
        }]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $cameras = $query->latest()->paginate(10)->withQueryString();
        return view('cameras.index', compact('cameras'));
    }

    public function create(): View
    {
        return view('cameras.create');
    }

    public function store(StoreCameraRequest $request): RedirectResponse
    {
        Camera::create($request->validated());
        return redirect()->route('cameras.index')->with('success', 'Camera created successfully.');
    }

    public function show(Camera $camera): View
    {
        return view('cameras.show', compact('camera'));
    }

    public function edit(Camera $camera): View
    {
        return view('cameras.edit', compact('camera'));
    }

    public function update(UpdateCameraRequest $request, Camera $camera): RedirectResponse
    {
        $camera->update($request->validated());
        return redirect()->route('cameras.index')->with('success', 'Camera updated successfully.');
    }

    public function destroy(Camera $camera): RedirectResponse
    {
        $camera->delete();
        return redirect()->route('cameras.index')->with('success', 'Camera deleted successfully.');
    }
}
