<?php

namespace App\Http\Controllers\Checkout;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $user = Auth::user();

        $cart = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        if (!$cart || $cart->isEmpty()) {
            flash()->error(__('messages.Cart is empty'));
            return redirect()->back();
        }

        DB::beginTransaction();

        try {

            $total = 0;
            $lineItems = [];
            foreach ($cart as $item) {

                $priceCents = $item->product->price * 100;
                $total += ($priceCents * $item->qty);

                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $item->product->name,
                        ],
                        'unit_amount' => $priceCents,
                    ],
                    'quantity' => $item->qty,
                ];
            }


            $order = Order::where('user_id', $user->id)
                ->where('status', 'pending')
                ->first();

            if (!$order) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'total_amount' => $total,
                    'status' => 'pending'
                ]);
            } else {
                $order->update([
                    'total_amount' => $total
                ]);
            }


            // $order = Order::create([
            //     'user_id' => $user->id,
            //     'total_amount' => $total,
            // ]);

            Stripe::setApiKey(config('services.stripe.secret'));
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('cancel'),
                'metadata' => [
                    'order_id' => $order->id
                ]
            ]);

            $order->update([
                'stripe_session_id' => $session->id
            ]);

            DB::commit();

            return redirect($session->url);
        } catch (\Exception $e) {

            DB::rollBack();
            flash()->error($e->getMessage());
            return redirect()->back();
        }
    }

    public function success()
    {
        return view('checkout.success');
    }

    public function cancel()
    {
        $user = Auth::user();

        $order = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($order) {
            $order->update([
                'status' => 'canceled'
            ]);
        }

        return view('checkout.cancel');
    }
}
