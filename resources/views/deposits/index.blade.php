<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #fff;">
            {{ __('Add Funds') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="overflow-hidden shadow-lg rounded-lg">
                <div class="p-8">
                    <h3 class="text-2xl font-bold mb-6 text-white">💳 Add Funds</h3>

                    <form method="POST" action="{{ route('deposits.store') }}">
                        @csrf
                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-2 text-white">Amount (USD)</label>
                            <input type="number" name="amount" step="0.01" min="5" max="10000" required
                                   style="background: #0f172a; border: 1px solid rgba(168, 85, 247, 0.2); color: white;"
                                   class="w-full rounded-lg p-3">
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-3 text-white">Payment Method</label>
                            <div class="grid grid-cols-2 gap-4">
                                <label style="background: #0f172a; border: 2px solid rgba(168, 85, 247, 0.2);" class="p-4 rounded-lg cursor-pointer">
                                    <input type="radio" name="payment_method" value="paypal" required class="mr-2">
                                    <span class="text-white">PayPal</span>
                                </label>
                                <label style="background: #0f172a; border: 2px solid rgba(168, 85, 247, 0.2);" class="p-4 rounded-lg cursor-pointer">
                                    <input type="radio" name="payment_method" value="stripe" required class="mr-2">
                                    <span class="text-white">Card</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" style="background: #9333ea;" class="w-full text-white px-6 py-4 rounded-lg hover:bg-purple-700 transition font-bold">
                            💰 Add Funds
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
