<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $zones = ShippingZone::with('rates')->latest()->get();

        return view('admin.shipping.index', compact('zones'));
    }

    public function create()
    {
        return view('admin.shipping.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_from' => 'nullable|string|max:20',
            'zip_to' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        ShippingZone::create($validated);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Shipping zone created successfully');
    }

    public function edit(ShippingZone $shipping)
    {
        return view('admin.shipping.edit', ['zone' => $shipping]);
    }

    public function update(Request $request, ShippingZone $shipping)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_from' => 'nullable|string|max:20',
            'zip_to' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $shipping->update($validated);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Shipping zone updated successfully');
    }

    public function destroy(ShippingZone $shipping)
    {
        $shipping->delete();

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Shipping zone deleted successfully');
    }

    public function storeRate(Request $request)
    {
        $validated = $request->validate([
            'zone_id' => 'required|exists:shipping_zones,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:free,flat,weight',
            'rate' => 'required|numeric|min:0',
            'min_weight' => 'nullable|numeric|min:0',
            'max_weight' => 'nullable|numeric|min:0|gt:min_weight',
            'estimated_days_min' => 'nullable|integer|min:1',
            'estimated_days_max' => 'nullable|integer|min:1|gte:estimated_days_min',
            'is_active' => 'boolean',
        ]);

        ShippingRate::create($validated);

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Shipping rate created successfully');
    }

    public function destroyRate(ShippingRate $rate)
    {
        $rate->delete();

        return redirect()->route('admin.shipping.index')
            ->with('success', 'Shipping rate deleted successfully');
    }
}
