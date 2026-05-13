<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,_id',
            'route_id' => 'required|exists:routes,_id',
            'cargo_type' => 'required|string',
            'weight_kg' => 'required|numeric|min:0.1',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric',
            'insurance_required' => 'boolean',
            'insurance_cost' => 'nullable|numeric',
            'pickup_date' => 'required|date',
            'special_handling' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $route = Route::find($request->route_id);
        $deliveryDate = now()->addDays($route->estimated_days);

        $shipment = Shipment::create([
            'user_id' => $request->user_id,
            'route_id' => $request->route_id,
            'tracking_number' => 'TRK-' . strtoupper(Str::random(12)),
            'cargo_type' => $request->cargo_type,
            'weight_kg' => $request->weight_kg,
            'description' => $request->description,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'status' => 'pending',
            'pickup_date' => $request->pickup_date,
            'delivery_date' => $deliveryDate,
            'insurance_required' => $request->insurance_required ?? false,
            'insurance_cost' => $request->insurance_cost ?? 0,
            'special_handling' => $request->special_handling,
        ]);

        return response()->json([
            'message' => 'Shipment created successfully',
            'shipment' => $shipment,
        ], 201);
    }

    public function track($trackingNumber)
    {
        $shipment = Shipment::where('tracking_number', $trackingNumber)->first();
        if (!$shipment) {
            return response()->json(['message' => 'Shipment not found'], 404);
        }

        return response()->json($shipment, 200);
    }

    public function getUserShipments($userId)
    {
        $shipments = Shipment::where('user_id', $userId)->get();
        return response()->json($shipments, 200);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,confirmed,in-transit,delivered,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['message' => 'Shipment not found'], 404);
        }

        $shipment->update(['status' => $request->status]);
        return response()->json($shipment, 200);
    }
}
