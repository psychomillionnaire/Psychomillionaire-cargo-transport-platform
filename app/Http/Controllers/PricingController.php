<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PricingController extends Controller
{
    public function index()
    {
        $pricing = Pricing::all();
        return response()->json($pricing, 200);
    }

    public function calculatePrice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'weight_kg' => 'required|numeric|min:0.1',
            'cargo_type' => 'required|string',
            'route_id' => 'required',
            'insurance' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pricing = Pricing::where('cargo_type', $request->cargo_type)->first();
        if (!$pricing) {
            return response()->json(['message' => 'Cargo type not found'], 404);
        }

        $weight = $request->weight_kg;
        $basePrice = $pricing->price_per_kg * $weight;
        $minimumCharge = $pricing->minimum_charge;
        $subtotal = max($basePrice, $minimumCharge);

        // Apply surcharge
        $surcharge = $subtotal * ($pricing->surcharge_percentage / 100);
        $subtotal += $surcharge;

        $insurance = 0;
        if ($request->insurance) {
            $insurance = $subtotal * 0.05; // 5% insurance
        }

        $total = $subtotal + $insurance;

        return response()->json([
            'weight_kg' => $weight,
            'cargo_type' => $request->cargo_type,
            'base_price' => $basePrice,
            'minimum_charge' => $minimumCharge,
            'subtotal' => $subtotal,
            'surcharge' => $surcharge,
            'insurance' => $insurance,
            'total_price' => round($total, 2),
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cargo_type' => 'required|string|unique:pricing',
            'min_weight' => 'required|numeric',
            'max_weight' => 'required|numeric',
            'price_per_kg' => 'required|numeric',
            'minimum_charge' => 'required|numeric',
            'surcharge_percentage' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pricing = Pricing::create($request->all());
        return response()->json($pricing, 201);
    }
}
