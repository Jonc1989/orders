@csrf

<div>
    <x-input-label for="order_number" :value="__('Number')" />
    <x-text-input id="order_number" name="order_number" type="text" class="mt-1 block w-full"
        :value="old('order_number', $order->order_number ?? '')" required autofocus autocomplete="order_number" />
    <x-input-error class="mt-2" :messages="$errors->get('order_number')" />
</div>

<div>
    <x-input-label for="customer_id" :value="__('Customer')" />

    <select name="customer_id" id="customer_id"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

        @foreach($customers as $customer)
            <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                {{ $customer->first_name }} {{ $customer->last_name }} {{ $customer->id }}
            </option>
        @endforeach

    </select>

    <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
</div>

<div>
    <x-input-label for="status" :value="__('Status')" />

    <select id="status" name="status"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">

        <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>
            Pending
        </option>

        <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>
            Processing
        </option>

        <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>
            Completed
        </option>

        <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>
            Cancelled
        </option>
    </select>

    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>

<div>
    <x-input-label for="notes" :value="__('Notes')" />

    <textarea id="notes" name="notes" rows="4"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $order->notes) }}</textarea>

    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
</div>