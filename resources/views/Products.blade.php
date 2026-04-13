<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Search --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="GET" action="/products">
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ $search ?? '' }}"
                                placeholder="Search products..."
                                class="w-full border-gray-300 rounded-md shadow-sm">
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                Search
                            </button>
                            <a href="/products"
                                class="border-2 border-gray-400 text-gray-400 hover:bg-gray-400 hover:text-white px-4 py-2 rounded">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Product Cards --}}
            <div class="grid grid-cols-3 gap-4">
                @forelse($products as $p)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h4 class="text-lg font-semibold text-gray-800">{{ $p->name }}</h4>
                        <span class="text-xs text-white bg-blue-500 rounded-full px-2 py-1">
                            {{ $p->category }}
                        </span>
                        <p class="text-gray-600 text-sm mt-2">{{ $p->description }}</p>
                    </div>
                @empty
                    <div class="col-span-3 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center text-gray-400">
                        No products found.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>