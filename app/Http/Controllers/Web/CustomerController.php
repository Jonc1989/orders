<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{
    /**
     * 
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $customers = Customer::paginate(10);

        return view('customers.index', [
            'customers' => $customers,
        ]);
    }

    /**
     * 
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function create(Request $request): View
    {
        return view('customers.create');
    }

    /**
     * 
     * @param StoreCustomerRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        Customer::create($request->validated());

        return redirect()
            ->route('customers.index')
            ->with('success', 'Ok');
    }

    /**
     * 
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    public function show($id): View
    {
        $customer = Customer::find($id);

        return view('customers.edit', [
            'customer' => $customer
        ]);
    }

    /**
     * 
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id): View
    {
        $customer = Customer::find($id);

        return view('customers.edit', [
            'customer' => $customer
        ]);
    }

    /**
     * Summary of update
     * @param UpdateCustomerRequest $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function update(UpdateCustomerRequest $request, $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        $customer->update($request->validated());

        return redirect()
            ->route('customers.index')
            ->with('success', 'Ok');
    }

    /**
     * Summary of destroy
     * @param Customer $customer
     * @return RedirectResponse
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        Gate::authorize('delete', $customer);

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Ok');
    }
}
