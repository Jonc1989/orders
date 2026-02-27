<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Order;
use App\Models\Customer;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    /**
     * Summary of index
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request): View
    {
        $filters = array_filter(
            $request->only(['status', 'customer_id', 'from_date', 'to_date'])
        );

        $orders = Order::with(['customer', 'user'])
            ->filter($filters)
            ->latest()
            ->get();

        $customers = Customer::orderBy('first_name')->get();

        return view('orders.index', compact('orders', 'customers'));

    }

    /**
     * Summary of create
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function create(Request $request): View
    {
        $customers = Customer::all();

        return view('orders.create', [
            'customers' => $customers
        ]);
    }

    /**
     * Summary of store
     * @param StoreOrderRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $validated['user_id'] = auth()->id();

        Order::create($validated);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Ok');
    }

    /**
     * Summary of edit
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id): View
    {
        $order = Order::find($id);
        $customers = Customer::all();

        return view('orders.edit', [
            'order' => $order,
            'customers' => $customers
        ]);
    }

    /**
     * Summary of update
     * @param UpdateOrderRequest $request
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateOrderRequest $request, $id): RedirectResponse
    {
        $order = Order::findOrFail($id);
        Gate::authorize('update', $order);
        
        $order->update($request->validated());

        return redirect()
            ->route('orders.index')
            ->with('success', 'Ok');
    }

    /**
     * Summary of destroy
     * @param mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Ok');
    }
}
