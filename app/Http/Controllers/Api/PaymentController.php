<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\RewardPointsTransaction;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function createPayment(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:credit_card,paypal,stripe,wallet',
            'payment_details' => 'nullable|array',
        ]);

        $order = Order::where('user_id', $request->user()->id)->findOrFail($validated['order_id']);

        if ($order->status !== 'pending') {
            return response()->json(['error' => 'Order is not pending payment'], 400);
        }

        // Check if payment already exists for this order
        $existingPayment = Payment::where('order_id', $order->id)
            ->whereIn('status', ['completed', 'processing'])
            ->first();

        if ($existingPayment) {
            return response()->json(['error' => 'Payment already processed for this order'], 400);
        }

        // Handle wallet payment
        if ($validated['payment_method'] === 'wallet') {
            $user = $request->user();

            if ($user->wallet_balance < $order->total) {
                return response()->json(['error' => 'Insufficient wallet balance'], 400);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'payment_method' => 'wallet',
                'transaction_id' => 'WALLET-' . strtoupper(Str::random(12)),
                'amount' => $order->total,
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            // Deduct from wallet
            $balanceBefore = $user->wallet_balance;
            $user->decrement('wallet_balance', $order->total);
            $user->refresh();

            WalletTransaction::create([
                'user_id' => $user->id,
                'amount' => $order->total,
                'type' => 'debit',
                'source' => 'order_payment',
                'sourceable_id' => $order->id,
                'sourceable_type' => Order::class,
                'description' => 'Payment for order ' . $order->order_number,
                'balance_before' => $balanceBefore,
                'balance_after' => $user->wallet_balance,
            ]);

            // Update order status
            $order->update(['status' => 'processing']);

            // Award reward points
            if ($order->points_earned > 0) {
                $user->increment('reward_points', $order->points_earned);

                RewardPointsTransaction::create([
                    'user_id' => $user->id,
                    'points' => $order->points_earned,
                    'type' => 'earned',
                    'source' => 'purchase',
                    'sourceable_id' => $order->id,
                    'sourceable_type' => Order::class,
                    'description' => 'Points earned from order ' . $order->order_number,
                ]);
            }

            return response()->json([
                'message' => 'Payment completed successfully',
                'payment' => $payment->load('order'),
            ], 201);
        }

        // For other payment methods (credit_card, paypal, stripe)
        // In a real application, you would integrate with payment gateways here
        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'payment_method' => $validated['payment_method'],
            'transaction_id' => strtoupper($validated['payment_method']) . '-' . strtoupper(Str::random(12)),
            'amount' => $order->total,
            'status' => 'processing',
            'payment_details' => $validated['payment_details'] ?? [],
        ]);

        return response()->json([
            'message' => 'Payment initiated',
            'payment' => $payment,
            'next_step' => 'Complete payment with gateway',
        ], 201);
    }

    public function confirmPayment(Request $request, $id)
    {
        $payment = Payment::where('user_id', $request->user()->id)->findOrFail($id);

        if ($payment->status === 'completed') {
            return response()->json(['error' => 'Payment already completed'], 400);
        }

        // In a real application, verify payment with the gateway here
        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        $order = $payment->order;
        $order->update(['status' => 'processing']);

        // Award reward points
        if ($order->points_earned > 0) {
            $user = $request->user();
            $user->increment('reward_points', $order->points_earned);

            RewardPointsTransaction::create([
                'user_id' => $user->id,
                'points' => $order->points_earned,
                'type' => 'earned',
                'source' => 'purchase',
                'sourceable_id' => $order->id,
                'sourceable_type' => Order::class,
                'description' => 'Points earned from order ' . $order->order_number,
            ]);
        }

        return response()->json([
            'message' => 'Payment confirmed successfully',
            'payment' => $payment->load('order'),
        ]);
    }

    public function index(Request $request)
    {
        $payments = Payment::where('user_id', $request->user()->id)
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($payments);
    }

    public function show($id)
    {
        $payment = Payment::where('user_id', request()->user()->id)
            ->with('order', 'refunds')
            ->findOrFail($id);

        return response()->json($payment);
    }
}
