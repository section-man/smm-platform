<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #fff;">
            {{ __('Services') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(168, 85, 247, 0.2);" class="overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-3xl font-bold mb-2 text-white">🚀 TikTok SMM Services</h3>
                    <p style="color: #9ca3af;" class="mb-8">Boost your TikTok presence with our premium services</p>

                    @foreach($groupedServices as $type => $services)
                        <div class="mb-10">
                            <h4 class="text-2xl font-semibold mb-6 uppercase" style="color: #c084fc;">
                                @if($type == 'likes') ❤️ @elseif($type == 'views') 👁️ @elseif($type == 'followers') 👥 @else 💬 @endif
                                {{ ucfirst($type) }}
                            </h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($services as $service)
                                    <div style="background: #0f172a; border: 2px solid rgba(168, 85, 247, 0.2);" class="rounded-lg p-6 hover:border-purple-500 hover:shadow-2xl transition-all duration-300">
                                        <h5 class="font-bold text-xl mb-3 text-white">{{ $service->name }}</h5>
                                        <p style="color: #9ca3af;" class="text-sm mb-4 min-h-[3rem]">{{ $service->description }}</p>
                                        
                                        <div class="mb-4">
                                            <span class="text-3xl font-bold" style="color: #86efac;">
                                                ${{ number_format($service->price_per_unit, 4) }}
                                            </span>
                                            <span style="color: #9ca3af;" class="text-sm ml-2">per {{ rtrim($type, 's') }}</span>
                                        </div>
                                        
                                        <div class="text-sm mb-6" style="color: #9ca3af;">
                                            <p>📊 Min: {{ number_format($service->min_quantity) }}</p>
                                            <p>📈 Max: {{ number_format($service->max_quantity) }}</p>
                                        </div>
                                        
                                        <a href="{{ route('services.show', $service) }}" 
                                           style="background: #9333ea;" 
                                           class="block text-center text-white px-4 py-3 rounded-lg hover:bg-purple-700 transition font-semibold">
                                            Order Now →
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>