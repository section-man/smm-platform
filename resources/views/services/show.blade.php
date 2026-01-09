<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #fff;">
            {{ $service->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="overflow-hidden shadow-lg rounded-lg">
                <div class="p-8">
                    <!-- Service Info -->
                    <div class="mb-8">
                        <h3 class="text-3xl font-bold mb-4 text-white">{{ $service->name }}</h3>
                        <p style="color: #9ca3af;" class="mb-6 text-lg">{{ $service->description }}</p>
                        
                        <div style="background: rgba(147, 51, 234, 0.1); border: 1px solid rgba(168, 85, 247, 0.3);" class="p-6 rounded-lg mb-6">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm mb-2" style="color: #9ca3af;">💰 Price per unit</p>
                                    <p class="text-3xl font-bold" style="color: #86efac;">
                                        ${{ number_format($service->price_per_unit, 4) }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm mb-2" style="color: #9ca3af;">💳 Your Balance</p>
                                    <p class="text-3xl font-bold" style="color: #c084fc;">
                                        ${{ number_format(auth()->user()->balance, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Form -->
                    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">

                        <!-- TikTok URL -->
                        <div class="mb-6">
                            <label for="tiktok_url" class="block text-sm font-medium mb-2 text-white">
                                🎬 TikTok Video/Profile URL *
                            </label>
                            <input type="url" 
                                   name="tiktok_url" 
                                   id="tiktok_url"
                                   required
                                   placeholder="https://www.tiktok.com/@username/video/..."
                                   style="background: #0f172a; border: 1px solid rgba(168, 85, 247, 0.2); color: white;"
                                   class="w-full rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500 p-3">
                            @error('tiktok_url')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div class="mb-6">
                            <label for="quantity" class="block text-sm font-medium mb-2 text-white">
                                📊 Quantity *
                            </label>
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity"
                                   required
                                   min="{{ $service->min_quantity }}"
                                   max="{{ $service->max_quantity }}"
                                   value="{{ $service->min_quantity }}"
                                   style="background: #0f172a; border: 1px solid rgba(168, 85, 247, 0.2); color: white;"
                                   class="w-full rounded-lg shadow-sm focus:border-purple-500 focus:ring-purple-500 p-3">
                            <p class="text-sm mt-2" style="color: #9ca3af;">
                                Min: {{ number_format($service->min_quantity) }} | 
                                Max: {{ number_format($service->max_quantity) }}
                            </p>
                            @error('quantity')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price Calculator -->
                        <div style="background: rgba(147, 51, 234, 0.1); border: 1px solid rgba(168, 85, 247, 0.3);" class="p-6 rounded-lg mb-6">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-medium text-white">Total Price:</span>
                                <span class="text-4xl font-bold" style="color: #c084fc;" id="totalPrice">
                                    $0.00
                                </span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex gap-4">
                            <button type="submit" 
                                    style="background: #9333ea;"
                                    class="flex-1 text-white px-6 py-4 rounded-lg hover:bg-purple-700 transition font-bold text-lg">
                                🚀 Place Order
                            </button>
                            <a href="{{ route('services.index') }}" 
                               style="background: rgba(30, 41, 59, 0.8); border: 1px solid rgba(168, 85, 247, 0.2);"
                               class="flex-1 text-white px-6 py-4 rounded-lg hover:bg-gray-700 transition text-center font-bold text-lg">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time price calculator
        const quantityInput = document.getElementById('quantity');
        const totalPriceDisplay = document.getElementById('totalPrice');
        const pricePerUnit = {{ $service->price_per_unit }};

        function updatePrice() {
            const quantity = parseInt(quantityInput.value) || 0;
            const total = quantity * pricePerUnit;
            totalPriceDisplay.textContent = '$' + total.toFixed(2);
        }

        quantityInput.addEventListener('input', updatePrice);
        
        // Initial price calculation
        updatePrice();
    </script>
</x-app-layout>