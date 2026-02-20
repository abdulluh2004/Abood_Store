<?php

namespace App\Http\Controllers\website;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AddToCartController extends Controller
{
    public function index()
    {
        $cart_items = Cart::where('user_id', Auth::id())
            ->with('product:name,image,short_description,selling_price,qty,id,created_at,updated_at')
            ->get();
        return view('website.cart.inadex', compact('cart_items'));
    }

    public function AddToCart(Request $request, string $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1'
        ]);
        $product = Product::findOrFail($id);
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            if (($cart->qty + $request->qty) <= $product->qty) {
                $newQty = $cart->qty + $request->qty;
                $cart->update(['qty' => $newQty]);
                flash()->success(__('messages.Quantity updated successfully'));
                return redirect()->back();
            } else {
                flash()->error(__('messages.The required quantity is not available'));
                return redirect()->back();
            }
        } else {
            if ($request->qty <= $product->qty) {
                Cart::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'qty' => $request->qty
                ]);
                flash()->success($product->name . ' ' . __('messages.added to cart successfully'));
                return redirect()->back();
            } else {
                flash()->error(__('messages.The required quantity is not available'));
                return redirect()->back();
            }
        }
    }

    public function UpdateQty(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1'
        ]);
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->select('qty', 'id' , 'product_id')
            ->firstOrFail();
        $product = Product::findOrFail($cart->product_id);
        if ($request->qty <= $product->qty) {
            $cart->update([
                'qty' => $request->qty,
            ]);
            flash()->success(__('messages.Qty updated successfully'));
            return redirect()->back();
        } else {
            flash()->error(__('messages.The required quantity is not available'));
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        Cart::destroy($id);
        flash()->success(__('messages.product deleted successfully'));
        return redirect()->back();
    }
}
