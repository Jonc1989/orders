<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CustomerResource;
use App\Http\Resources\OrderResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    /**
     * Summary of index
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $customers = Customer::all();

        return CustomerResource::collection($customers);
    }

    /**
     * Summary of orders
     * @param mixed $id
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function orders($id)
    {
        $customer = Customer::with('orders')->findOrFail($id);

        return OrderResource::collection($customer->orders);
    }
}
