<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserOrder; // Assuming your model is UserOrder
use Illuminate\Support\Facades\Auth; // Auth facade add karein

class OrderController extends Controller
{
    public function store(Request $request)
{
    try {
        // Validation
        $validatedData = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'phone'    => 'required|string|max:20',
            'product'  => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'address'  => 'required|string|max:500',
        ]);

        // Agar user login hai to ID le lo warna null
        $userId = Auth::check() ? Auth::id() : null;

        // Save order
        UserOrder::create([
            'user_id'         => $userId,
            'full_name'       => $validatedData['name'],
            'email'           => $validatedData['email'],
            'phone_number'    => $validatedData['phone'],
            'product_name'    => $validatedData['product'],
            'quantity'        => $validatedData['quantity'],
            'delivery_address'=> $validatedData['address'],
            'status'          => 'Pending',
        ]);

        // Success response
        return response()->json([
            'success' => true,
            'message' => 'Your order is confirmed! We’ve started processing your glamour package. 🚚'
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation error occurred.',
            'errors'  => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong while placing the order.',
            'error'   => $e->getMessage()
        ], 500);
    }
}

    
public function fetchOrders()
{
    if (!Auth::check()) {
        // Agar user login nahi hai to empty response ya error bhejo
        return response()->json([], 200);
    }

    // Sirf current logged-in user ke orders
    $orders = UserOrder::where('user_id', Auth::id())
                ->latest()
                ->get();

    return response()->json($orders);
}



}
