<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            New order
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <form id="create-order" method="post" action="{{ route('orders.store') }}" class="mt-6 space-y-6">
                            @csrf

                            <div>
                                <x-input-label for="order_number" :value="__('Number')" />
                                <x-text-input id="order_number" name="order_number" type="text" class="mt-1 block w-full" :value="old('order_number')" required autofocus autocomplete="order_number" />
                                <x-input-error class="mt-2" :messages="$errors->get('order_number')" />
                            </div>

                            <div>
                                <x-input-label for="customer_id" :value="__('Customer')" />

                                <select name="customer_id"
                                    id="customer_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->first_name }} {{ $customer->last_name }}
                                        </option>
                                    @endforeach

                                </select>

                                <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="status" :value="__('Status')" />

                                <select id="status" 
                                        name="status" 
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>
                                        Processing
                                    </option>

                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled
                                    </option>
                                </select>

                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="notes" :value="__('Notes')" />

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="4"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                >{{ old('notes') }}</textarea>

                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('orders.index') }}" 
                                class="text-gray-600 hover:text-gray-900 text-sm">
                                    Cancel
                                </a>

                                <x-primary-button>Save</x-primary-button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
