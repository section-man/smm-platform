<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #fff;">
            {{ __('Transactions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-bold mb-6 text-white">📊 Transaction History</h3>

                    @if($transactions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr style="border-bottom: 1px solid rgba(168, 85, 247, 0.2);">
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Date</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Type</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Description</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Amount</th>
                                        <th class="text-left py-3 px-4 font-semibold" style="color: #9ca3af;">Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                        <tr style="border-bottom: 1px solid rgba(168, 85, 247, 0.1);">
                                            <td class="py-4 px-4" style="color: #9ca3af;">{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                            <td class="py-4 px-4">
                                                <span style="background: rgba(147, 51, 234, 0.2); color: #c084fc;" class="px-3 py-1 rounded-full text-sm font-semibold">
                                                    {{ ucfirst($transaction->type) }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-4 text-white">{{ $transaction->description }}</td>
                                            <td class="py-4 px-4 font-bold">
                                                @if($transaction->amount > 0)
                                                    <span style="color: #86efac;">+${{ number_format($transaction->amount, 2) }}</span>
                                                @else
                                                    <span style="color: #fca5a5;">-${{ number_format(abs($transaction->amount), 2) }}</span>
                                                @endif
                                            </td>
                                            <td class="py-4 px-4 font-semibold text-white">${{ number_format($transaction->balance_after, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-16">
                            <div class="text-6xl mb-4">📊</div>
                            <p class="text-xl mb-2 text-white">No transactions yet</p>
                            <p style="color: #9ca3af;">Your history will appear here</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>