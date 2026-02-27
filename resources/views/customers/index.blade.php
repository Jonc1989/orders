<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-end">
                <a href="{{ route('customers.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ms-3">
                    Add new
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg mt-6 p-6">
                <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="flex justify-between items-center bg-gray-100 font-semibold border-b border-gray-300">
                        <div class="px-4 py-4 w-full">Name</div>
                        <div class="px-4 py-4 w-full">Surname</div>
                        <div class="px-4 py-4 w-full">Email</div>
                        <div class="px-4 py-4 w-full">Telephone</div>
                        <div class="px-4 py-4 w-full">Actions</div>
                    </div>

                    @foreach($customers as $customer)
                        <div class="flex justify-between items-center border-b border-gray-200
                                    odd:bg-white even:bg-gray-50">
                            <div class="px-4 py-4 w-full">{{ $customer->first_name }}</div>
                            <div class="px-4 py-4 w-full">{{ $customer->last_name }}</div>
                            <div class="px-4 py-4 w-full">{{ $customer->email }}</div>
                            <div class="px-4 py-4 w-full">{{ $customer->phone }}</div>
                            <div class="px-4 py-4 w-full flex">
                                <a href="{{ route('customers.edit', $customer->id) }}" class="flex items-center pe-4">
                                    Edit
                                </a>

                                @can('delete', $customer)
                                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this customer?')">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-6">
                {{ $customers->links('vendor.pagination.simple-tailwind') }}
            </div>
        </div>
    </div>
</x-app-layout>