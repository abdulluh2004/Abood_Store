<?php

namespace App\Http\Controllers\website;

use App\Models\Product;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Laravel\Prompts\select;

class AddToCartController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();
        $cart_items = Cart::where('user_id', $user_id)->with('Product')->get();
        return view('website.cart.inadex', compact('cart_items'));
    }

    public function AddToCart(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $user_id = Auth::user()->id;

        if (Cart::where('product_id', $product->id)->where('user_id', $user_id)->exists()) {

            $cart = Cart::where('user_id', $user_id)->where('product_id', $product->id)->first();
            if ($request->qty >= 1 && ($cart->qty + $request->qty) <= $product->qty) {
                $newQty = $cart->qty + $request->qty;
                $cart->update(['qty' => $newQty]);
                return redirect()->back()->with('success', __('messages.Quantity updated successfully'));
            } else {
                return redirect()->back()->with('error', __('messages.The required quantity is not available'));
            }
        } else {
            if ($request->qty <= $product->qty) {
                Cart::create([
                    'product_id' => $product->id,
                    'user_id' => $user_id,
                    'qty' => $request->qty
                ]);
                return redirect()->back()->with('success', $product->name . ' ' . __('messages.added to cart successfully'));
            } else {
                return redirect()->back()->with('error', __('messages.The required quantity is not available'));
            }
        }
    }

    public function UpdateQty(Request $request, $id, $product_id)
    {
        $product = Product::findOrFail($product_id);
        $cart = Cart::where('id', $id)->select('qty', 'id')->first();
        // dd($cart);
        if ($request->qty >= 1 && ($cart->qty + $request->qty) <= $product->qty) {
            $cart->update([
                'qty' => $request->qty,
            ]);
            return redirect()->back()->with('success', __('messages.Qty updated successfully'));
        } else {
            return redirect()->back()->with('error', __('messages.The required quantity is not available'));
        }
        // dd($request);
    }

    public function destroy($id)
    {
        Cart::destroy($id);
        return redirect()->back()->with('success', __('messages.product deleted successfully'));
    }
}
