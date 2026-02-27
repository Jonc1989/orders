<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-end">
                <form method="GET" class=" grid grid-cols-1 md:grid-cols-8 gap-4">
                    <select name="status" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">All statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing
                        </option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                        </option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                        </option>
                    </select>

                    <select name="customer_id" class="border-gray-300 rounded-md shadow-sm ms-3">
                        <option value="">All customers</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->first_name }} {{ $customer->last_name }}
                            </option>
                        @endforeach
                    </select>

                    <a href="{{ route('orders.index') }}" type="button" class="ms-3 text-gray-600">
                        Clear
                    </a>

                    <x-primary-button class="ms-3">
                        {{ __('Filter') }}
                    </x-primary-button>
                </form>

                <a href="{{ route('orders.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ms-3">
                    Add new
                </a>
            </div>

            <div class="bg-white shadow sm:rounded-lg mt-6">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg border border-gray-200">
                            <div
                                class="flex justify-between items-center bg-gray-100 font-semibold border-b border-gray-300">
                                <div class="px-4 py-4 w-full">Number</div>
                                <div class="px-4 py-4 w-full">Customer</div>
                                <div class="px-4 py-4 w-full">Creator</div>
                                <div class="px-4 py-4 w-full">Status</div>
                                <div class="px-4 py-4 w-full">Notes</div>
                                <div class="px-4 py-4 w-full">Actions</div>
                            </div>

                            @foreach($orders as $order)
                                <div
                                    class="flex justify-between items-center border-b border-gray-200 odd:bg-white even:bg-gray-50">
                                    <div class="px-4 py-4 w-full">
                                        {{ $order->order_number }}
                                    </div>
                                    <div class="px-4 py-4 w-full">
                                        {{ $order->customer->first_name }}
                                        {{ $order->customer->last_name }}
                                    </div>
                                    <div class="px-4 py-4 w-full">
                                        {{ $order->user->name }}
                                    </div>
                                    <div class="px-4 py-4 w-full">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                                    @elseif($order->status === 'completed') bg-green-100 text-green-800
                                                    @else bg-red-100 text-red-800
                                                    @endif
                                                ">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>

                                    <div class="px-4 py-4 w-full">
                                        {{ $order->notes }}
                                    </div>

                                    <div class="px-4 py-4 w-full flex">
                                        @can('update', $order)
                                            <a href="{{ route('orders.edit', $order->id) }}"
                                                class="pe-4">
                                                Edit
                                            </a>
                                        @endcan
                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Are you sure you want to delete this order?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>