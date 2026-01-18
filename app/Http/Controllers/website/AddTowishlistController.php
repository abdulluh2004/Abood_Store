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
        $user_id = Auth::id();
        $wishlist_items = wishlist::where('user_id', $user_id)->with('product')->get();
        // dd($wishlist);
        return view('website.wishlist.index', compact('wishlist_items'));
    }

    public function AddTowishlist(String $id)
    {
        $user_id = Auth::id();
        $product = Product::findORFail($id);
        // dd($product);
        if (!wishlist::where('product_id', $product->id)->exists()) {
            wishlist::create([
                'user_id' => $user_id,
                'product_id' => $product->id
            ]);
            return redirect()->back()->with('success', __($product->name . ' ' . 'add to wishlist'));
        } else {
            return redirect()->back()->with('error', __($product->name . ' ' . 'is alredy in wishlist'));
        }
    }

    public function destroy(string $id)
    {
        wishlist::destroy($id);
        return redirect()->back()->with('success' , __('messages.wishlist item deleted successfuly'));
    }

}
