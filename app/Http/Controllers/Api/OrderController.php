<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Summary of store
     * @param StoreOrderRequest $request
     * @return OrderResource
     */
    public function store(StoreOrderRequest $request): OrderResource
    {
        $validated = $request->validated();

        $validated['user_id'] = $request->user()->id;

        $order = Order::create($validated);

        return new OrderResource($order);
    }
}
