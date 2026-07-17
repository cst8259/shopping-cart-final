<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->get();
        return OrderResource::collection($orders);
    }

    public function show(int $id)
    {
        $order = Order::findOrFail($id);

        if ($order->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        } 

        return new OrderResource($order);
    }

    public function store(Request $request)
    {
        $order = new Order();
        $order->user_id = Auth::id();
        $order->save();

        if (isset($request['products'])) {
            $order->products()->attach($request['products']);        
        }

        return new OrderResource($order);
    }

    public function update(int $id, Request $request)
    {
        $order = Order::findOrFail($id);
        
        if ($order->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        } 

        if (isset($request['products'])) {
            $order->products()->sync($request['products']);        
        }

        return new OrderResource($order);
    }

    public function destroy(int $id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        
        $order->products()->detach();
        $order->delete();

        return response()->noContent();
    }
}
