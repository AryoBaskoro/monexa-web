<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 text-green-700" role="alert">
                    <p class="font-bold">Success</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($wallets as $wallet)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                        
                        <div class="h-32 p-6 flex flex-col justify-between text-white relative" 
                             style="background-color: {{ $wallet->color }};">
                            <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                            
                            <div class="relative z-10 flex justify-between items-start">
                                <span class="bg-white/20 backdrop-blur-sm px-2 py-1 rounded text-xs font-semibold uppercase tracking-wider">
                                    {{ $wallet->type }}
                                </span>
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" @click.away="open = false" class="text-white/80 hover:text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z" />
                                        </svg>
                                    </button>
                                    <div x-show="open" style="display: none;" class="absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-lg py-1 z-20 overflow-hidden">
                                        <a href="{{ route('wallets.edit', $wallet) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit</a>
                                        <form action="{{ route('wallets.destroy', $wallet) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this wallet?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="relative z-10">
                                <h3 class="font-bold text-lg truncate">{{ $wallet->name }}</h3>
                                <p class="text-xs opacity-80">Last updated: {{ $wallet->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <div class="p-6">
                            <p class="text-gray-500 text-sm font-medium uppercase mb-1">Current Balance</p>
                            <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 bg-white rounded-2xl border-2 border-dashed border-gray-300">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-50 text-indigo-600 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">No Wallets Yet</h3>
                        <p class="mt-1 text-gray-500">Start by creating your first wallet to track your money.</p>
                        <div class="mt-6">
                            <a href="{{ route('wallets.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                Create Wallet
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>