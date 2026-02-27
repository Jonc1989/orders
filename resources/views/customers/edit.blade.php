<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit customer
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <form method="POST" action="{{ route('customers.update', $customer->id) }}" class="mt-6 space-y-6">
                            @method('PUT')

                            @include('customers.partials.form', ['customer' => $customer])

                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('customers.index') }}" 
                                class="text-gray-600 hover:text-gray-900 text-sm">
                                    Atcelt
                                </a>

                                <x-primary-button>
                                    Save
                                </x-primary-button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>