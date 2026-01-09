<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #fff;">
            {{ __('My Orders') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.5);" class="p-4 rounded-lg mb-6">
                    <p style="color: #86efac;">{{ session('success') }}</p>
                </div>
            @endif

            <div style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-white">📦 Order History</h3>
                        <a href="{{ route('services.index') }}" style="background: #9333ea;" class="px-4 py-2 rounded-lg text-white font-semibold hover:bg-purple-700 transition">
                            + New Order
                        </a>
                    </div>

                    @if($orders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr style="border-bottom: 1px solid rgba(168, 85, 247, 0.2);">
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">ID</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Service</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Quantity</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Cost</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Status</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr style="border-bottom: 1px solid rgba(168, 85, 247, 0.1);">
                                            <td class="py-4 px-4">
                                                <span style="color: #c084fc; font-family: monospace;" class="font-bold">#{{ $order->id }}</span>
                                            </td>
                                            <td class="py-4 px-4 text-white">{{ $order->service->name }}</td>
                                            <td class="py-4 px-4 text-white">{{ number_format($order->quantity) }}</td>
                                            <td class="py-4 px-4 font-semibold" style="color: #86efac;">${{ number_format($order->total_price, 2) }}</td>
                                            <td class="py-4 px-4">
                                                <span style="background: rgba(251, 191, 36, 0.2); color: #fde047;" class="px-3 py-1 rounded-full text-sm font-semibold">
                                                    ⏳ {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-4" style="color: #9ca3af;">{{ $order->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-16">
                            <div class="text-6xl mb-4">📦</div>
                            <p class="text-xl mb-2 text-white">No orders yet</p>
                            <p style="color: #9ca3af;" class="mb-6">Start boosting your TikTok now!</p>
                            <a href="{{ route('services.index') }}" style="background: #9333ea;" class="inline-block px-6 py-3 rounded-lg text-white font-semibold hover:bg-purple-700 transition">
                                Browse Services
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>