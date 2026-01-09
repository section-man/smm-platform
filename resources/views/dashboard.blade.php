<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #fff;">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- Balance Card with Gradient -->
                <div style="background: linear-gradient(135deg, #9333ea 0%, #c084fc 100%); border-radius: 1rem; box-shadow: 0 10px 30px rgba(147, 51, 234, 0.3);" class="p-12 text-white mb-6">
                    <div class="flex justify-between items-center">
                    <div class="ml-4"> <!-- Added left margin to shift text further -->
                        <p class="text-sm opacity-90 mb-2">💰 Current Balance</p>
                        <p class="text-4xl font-bold">${{ number_format(auth()->user()->balance, 2) }}</p>
                        <p class="text-sm opacity-75 mt-2">Available for orders</p>
                    </div>
                    <div class="mr-4"> <!-- Added right margin for the button -->
                        <a href="#" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);" class="inline-block px-6 py-3 rounded-lg hover:bg-white hover:bg-opacity-30 transition font-semibold">
                            ➕ Add Funds
                        </a>
                    </div>
                </div>
            </div>


            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <a href="{{ route('services.index') }}" style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="rounded-lg shadow-lg p-6 hover:border-purple-500 transition">
                    <div class="text-5xl mb-3">🎯</div>
                    <h4 class="font-bold text-lg mb-2 text-white">Browse Services</h4>
                    <p style="color: #9ca3af;">TikTok Likes, Views, Followers & More</p>
                </a>

                <a href="{{ route('orders.index') }}" style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="rounded-lg shadow-lg p-6 hover:border-purple-500 transition">
                    <div class="text-5xl mb-3">📦</div>
                    <h4 class="font-bold text-lg mb-2 text-white">My Orders</h4>
                    <p style="color: #9ca3af;">Track your order status</p>
                </a>

                <a href="#" style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="rounded-lg shadow-lg p-6 hover:border-purple-500 transition">
                    <div class="text-5xl mb-3">📊</div>
                    <h4 class="font-bold text-lg mb-2 text-white">Transactions</h4>
                    <p style="color: #9ca3af;">View payment history</p>
                </a>
            </div>

            <!-- Stats -->
            <div style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-6 text-white">📈 Account Statistics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div style="background: rgba(147, 51, 234, 0.1); border: 1px solid rgba(168, 85, 247, 0.3);" class="text-center p-6 rounded-lg">
                            <p class="text-3xl font-bold" style="color: #c084fc;">{{ auth()->user()->orders->count() }}</p>
                            <p style="color: #9ca3af;" class="mt-2">Total Orders</p>
                        </div>
                        <div style="background: rgba(147, 51, 234, 0.1); border: 1px solid rgba(168, 85, 247, 0.3);" class="text-center p-6 rounded-lg">
                            <p class="text-3xl font-bold" style="color: #86efac;">0</p>
                            <p style="color: #9ca3af;" class="mt-2">Completed</p>
                        </div>
                        <div style="background: rgba(147, 51, 234, 0.1); border: 1px solid rgba(168, 85, 247, 0.3);" class="text-center p-6 rounded-lg">
                            <p class="text-3xl font-bold" style="color: #fde047;">0</p>
                            <p style="color: #9ca3af;" class="mt-2">Processing</p>
                        </div>
                        <div style="background: rgba(147, 51, 234, 0.1); border: 1px solid rgba(168, 85, 247, 0.3);" class="text-center p-6 rounded-lg">
                            <p class="text-3xl font-bold" style="color: #c084fc;">${{ number_format(auth()->user()->deposits->where('status', 'completed')->sum('amount'), 2) }}</p>
                            <p style="color: #9ca3af;" class="mt-2">Total Deposited</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>