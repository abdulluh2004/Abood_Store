<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order_item;
use App\Models\Order;
use App\Models\Payment;


class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function get_orders()
    {
        $orders = Order::with('user')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function single_order(string $id)
    {
        $order = Order::findOrFail($id);
        $order_items = Order_item::where('order_id' , $order->id)->get();
        return view('admin.orders.show' , compact('order' , 'order_items'));
    }

    public function get_payments()
    {
        $payments = Payment::with('order' , 'user')->get();
        return view('admin.payments.index' , compact('payments'));
    }
}
