<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomersController extends Controller
{
    public function index()
    {
        $customers = User::withCount('orders')->where('is_admin' , '0')->get();
        return view('admin.customers.index' , compact('customers'));
    }

    public function getCustomer(string $id)
    {
        $customer = User::FindOrFail($id);
        return view('admin.customers.show' , compact('customer'));
    }
}
