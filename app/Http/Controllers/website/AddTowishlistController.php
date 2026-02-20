<?php

namespace App\Http\Controllers\website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\wishlist;
use Illuminate\Support\Facades\Auth;

class AddTowishlistController extends Controller
{
    public function index()
    {
        $wishlist_items = wishlist::where('user_id', Auth::id())
        ->with('product')
        ->get();
        return view('website.wishlist.index', compact('wishlist_items'));
    }

    public function AddTowishlist(String $id)
    {
        $product = Product::findORFail($id);
        if (!wishlist::where('product_id', $product->id)->exists()) {
            wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id
            ]);
            flash()->success(__($product->name . ' ' . 'add to wishlist'));
            return redirect()->back();
        } else {
            flash()->warning(__($product->name . ' ' . 'is alredy in wishlist'));
            return redirect()->back();
        }
    }

    public function destroy(string $id)
    {
        wishlist::destroy($id);
        flash()->error(__('messages.wishlist item deleted successfuly'));
        return redirect()->back();
    }
}
