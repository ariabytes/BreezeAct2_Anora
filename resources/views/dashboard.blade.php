<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-4">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Quick Navigation</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="/products"
                            class="bg-slate-500 hover:bg-slate-600 text-white px-4 py-2 rounded">
                            Products
                        </a>
                        <a href="/products/create"
                            class="bg-slate-500 hover:bg-slate-600 text-white px-4 py-2 rounded">
                            Add Product
                        </a>
                        <a href="/productlist"
                            class="bg-slate-500 hover:bg-slate-600 text-white px-4 py-2 rounded">
                            Product List
                        </a>
                        <a href="/suppliers"
                            class="bg-slate-500 hover:bg-slate-600 text-white px-4 py-2 rounded">
                            Supplier
                        </a>
                        <a href="/stocks/create"
                            class="bg-slate-500 hover:bg-slate-600 text-white px-4 py-2 rounded">
                            Stock
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
