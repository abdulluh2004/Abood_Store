<?php

namespace App\Http\Controllers\Checkout;

use App\Http\Controllers\Controller;
use Stripe\Webhook;
use App\Models\Order;
use App\Models\Order_item;
use App\Models\Payment;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sig = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        $event = Webhook::constructEvent($payload, $sig, $secret);


        if ($event->type === 'checkout.session.completed') {

            DB::beginTransaction();

            try {

                $session = $event->data->object;
                $orderId = $session->metadata->order_id;
                $order = Order::findOrFail($orderId);

                if ($order->status !== 'pending') {
                    return response()->json(['already processed']);
                }

                $order->update(['status' => 'paid']);

                $cart = Cart::where('user_id', $order->user_id)
                    ->with('product')
                    ->get();

                foreach ($cart as $item) {

                    Order_item::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'price' => $item->product->price * 100,
                        'quantity' => $item->qty,
                    ]);

                    $item->product->decrement('qty', $item->qty);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'stripe_payment_intent' => $session->payment_intent,
                    'amount' => $order->total_amount,
                    'status' => 'succeeded',
                ]);

                $cart->each->delete();

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        if ($event->type === 'checkout.session.expired') {
            $order->update(['status' => 'canceled']);
        }

        return response()->json(['success']);
    }
}
