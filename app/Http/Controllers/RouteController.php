<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::where('is_active', true)->get();
        return response()->json($routes, 200);
    }

    public function chinaToTanzania()
    {
        $routes = Route::where('origin_country', 'China')
            ->where('destination_country', 'Tanzania')
            ->where('is_active', true)
            ->get();

        return response()->json($routes, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'origin_city' => 'required|string',
            'origin_country' => 'required|string',
            'destination_city' => 'required|string',
            'destination_country' => 'required|string',
            'distance_km' => 'required|numeric',
            'estimated_days' => 'required|integer',
            'base_price_per_kg' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $route = Route::create($request->all());
        return response()->json($route, 201);
    }

    public function show($id)
    {
        $route = Route::find($id);
        if (!$route) {
            return response()->json(['message' => 'Route not found'], 404);
        }
        return response()->json($route, 200);
    }

    public function update(Request $request, $id)
    {
        $route = Route::find($id);
        if (!$route) {
            return response()->json(['message' => 'Route not found'], 404);
        }

        $route->update($request->all());
        return response()->json($route, 200);
    }

    public function destroy($id)
    {
        $route = Route::find($id);
        if (!$route) {
            return response()->json(['message' => 'Route not found'], 404);
        }
        $route->delete();
        return response()->json(['message' => 'Route deleted'], 200);
    }
}
