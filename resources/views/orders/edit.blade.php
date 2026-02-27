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
                        <form id="create-order" method="post" action="{{ route('orders.update', $order->id) }}"
                            class="mt-6 space-y-6">
                            @method('PUT')

                            @include('orders.partials.form', ['order' => $order, 'customers' => $customers])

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