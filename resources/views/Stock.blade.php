<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stock') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Add / Edit Form --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        {{ isset($stock) ? 'Edit Stock' : 'Add Stock' }}
                    </h3>

                    <form method="POST"
                        action="{{ isset($stock) ? '/stocks/'.$stock->id : '/stocks' }}">
                        @csrf
                        @if(isset($stock))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Product</label>
                                <select name="product_id"
                                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">-- Select Product --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            {{ isset($stock) && $stock->product_id == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Supplier</label>
                                <select name="supplier_id"
                                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">-- Select Supplier --</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}"
                                            {{ isset($stock) && $stock->supplier_id == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" name="quantity"
                                    value="{{ isset($stock) ? $stock->quantity : '' }}"
                                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Type</label>
                                <select name="type"
                                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="in"
                                        {{ isset($stock) && $stock->type == 'in' ? 'selected' : '' }}>
                                        Stock In
                                    </option>
                                    <option value="out"
                                        {{ isset($stock) && $stock->type == 'out' ? 'selected' : '' }}>
                                        Stock Out
                                    </option>
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Remarks</label>
                                <input type="text" name="remarks"
                                    value="{{ isset($stock) ? $stock->remarks : '' }}"
                                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                {{ isset($stock) ? 'Update Stock' : 'Add Stock' }}
                            </button>
                            @if(isset($stock))
                                <a href="/stocks/create"
                                    class="border-2 border-gray-400 text-gray-400 hover:bg-gray-400 hover:text-white px-4 py-2 rounded">
                                    Cancel
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Search --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="/stocks/create">
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ $search ?? '' }}"
                                placeholder="Search stocks..."
                                class="w-full border-gray-300 rounded-md shadow-sm">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                Search
                            </button>
                            <a href="/stocks/create"
                                class="border-2 border-gray-400 text-gray-400 hover:bg-gray-400 hover:text-white px-4 py-2 rounded">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700 uppercase">
                            <tr>
                                <th class="px-4 py-2">ID</th>
                                <th class="px-4 py-2">Product</th>
                                <th class="px-4 py-2">Supplier</th>
                                <th class="px-4 py-2">Quantity</th>
                                <th class="px-4 py-2">Type</th>
                                <th class="px-4 py-2">Remarks</th>
                                <th class="px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stocks as $s)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $s->id }}</td>
                                    <td class="px-4 py-2">{{ $s->product->name }}</td>
                                    <td class="px-4 py-2">{{ $s->supplier->name }}</td>
                                    <td class="px-4 py-2">{{ $s->quantity }}</td>
                                    <td class="px-4 py-2">{{ $s->type == 'in' ? 'Stock In' : 'Stock Out' }}</td>
                                    <td class="px-4 py-2">{{ $s->remarks ?? '-' }}</td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <a href="/stocks/{{ $s->id }}/edit"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                            Edit
                                        </a>
                                        <form method="POST" action="/stocks/{{ $s->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-4 text-center text-gray-400">
                                        No stock records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>