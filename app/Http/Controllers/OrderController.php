<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('service')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'tiktok_url' => 'required|url',
            'quantity' => 'required|integer|min:1',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $quantity = $validated['quantity'];

        // Check quantity limits
        if ($quantity < $service->min_quantity) {
            return back()->withErrors([
                'quantity' => "Minimum quantity is {$service->min_quantity}"
            ])->withInput();
        }

        if ($quantity > $service->max_quantity) {
            return back()->withErrors([
                'quantity' => "Maximum quantity is {$service->max_quantity}"
            ])->withInput();
        }

        // Calculate total price
        $totalPrice = $quantity * $service->price_per_unit;

        // Check if user has enough balance
        if (auth()->user()->balance < $totalPrice) {
            return back()->withErrors([
                'balance' => 'Insufficient balance! Please add funds to your account.'
            ])->withInput();
        }

        // Process order in a database transaction
        DB::beginTransaction();
        try {
            $user = auth()->user();

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'service_id' => $service->id,
                'tiktok_url' => $validated['tiktok_url'],
                'quantity' => $quantity,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            // Deduct balance
            $balanceBefore = $user->balance;
            $user->balance -= $totalPrice;
            $user->save();

            // Record transaction
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'order',
                'amount' => -$totalPrice,
                'balance_before' => $balanceBefore,
                'balance_after' => $user->balance,
                'reference_type' => 'Order',
                'reference_id' => $order->id,
                'description' => "Order #{$order->id} - {$service->name} x{$quantity}",
            ]);

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', "🎉 Order placed successfully! Your {$service->name} order is being processed.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => 'Something went wrong. Please try again.'
            ])->withInput();
        }
    }

    public function show(Order $order)
    {
        // Make sure user owns this order
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }
}