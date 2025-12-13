<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen" 
         x-data="{ showBalance: localStorage.getItem('showBalance') === 'true' }"
         x-init="$watch('showBalance', val => localStorage.setItem('showBalance', val))">
         
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden flex flex-col justify-center min-h-[180px]">
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 blur-xl"></div>
                    <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 rounded-full bg-white opacity-10 blur-xl"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-center gap-3">
                            <h3 class="text-indigo-100 text-sm font-medium uppercase tracking-wider">Total Balance</h3>
                            <button @click="showBalance = !showBalance" class="text-indigo-200 hover:text-white transition-colors focus:outline-none">
                                <svg x-show="showBalance" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="!showBalance" style="display: none;" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <div class="mt-2 flex items-baseline gap-2 flex-wrap">
                            <span class="text-lg text-indigo-200">Rp</span>
                            <span x-show="showBalance" x-transition.opacity class="text-4xl sm:text-5xl font-bold tracking-tight">
                                {{ number_format($totalBalance, 0, ',', '.') }}
                            </span>
                            <span x-show="!showBalance" style="display: none;" class="text-4xl sm:text-5xl font-bold tracking-tight select-none">
                                •••••••
                            </span>
                        </div>
                        <p class="mt-4 text-xs text-indigo-200 opacity-80">Last updated: {{ now()->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-1 gap-4">
                    <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="flex items-center justify-center gap-3 w-full bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all hover:border-green-100 group h-full">
                        <div class="bg-green-100 text-green-600 p-2 rounded-lg group-hover:bg-green-600 group-hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        </div>
                        <span class="font-semibold text-gray-700 text-sm sm:text-base">Add Income</span>
                    </a>
                    <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="flex items-center justify-center gap-3 w-full bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all hover:border-red-100 group h-full">
                        <div class="bg-red-100 text-red-600 p-2 rounded-lg group-hover:bg-red-600 group-hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                        </div>
                        <span class="font-semibold text-gray-700 text-sm sm:text-base">Add Expense</span>
                    </a>
                </div>
            </div>

            <div x-data="{ slide: 0, total: {{ $wallets->count() }} }">
                
                <div class="flex flex-col sm:flex-row justify-between items-end sm:items-center mb-4 px-1 gap-4 sm:gap-0">
                    <div class="flex items-center gap-4">
                        <h3 class="text-lg font-bold text-gray-800">My Wallets</h3>
                        
                        @if($wallets->count() > 2)
                        <div class="flex gap-1">
                            <button @click="slide = Math.max(0, slide - 1)" 
                                    :class="slide === 0 ? 'text-gray-300 cursor-not-allowed' : 'text-gray-600 hover:bg-gray-200'"
                                    class="p-1 rounded-full transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                            </button>
                            <button @click="slide = Math.min(total - 2, slide + 1)" 
                                    :class="slide >= total - 2 ? 'text-gray-300 cursor-not-allowed' : 'text-gray-600 hover:bg-gray-200'"
                                    class="p-1 rounded-full transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
                            </button>
                        </div>
                        @endif
                    </div>
                    
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <a href="{{ route('transactions.transfer') }}" class="flex-1 sm:flex-none justify-center inline-flex items-center gap-1 text-sm text-blue-600 bg-blue-50 px-3 py-2 rounded-lg hover:bg-blue-100 font-medium transition-colors border border-blue-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                            Transfer
                        </a>
                        <a href="{{ route('wallets.create') }}" class="flex-1 sm:flex-none justify-center inline-flex items-center gap-1 text-sm text-white bg-indigo-600 px-3 py-2 rounded-lg hover:bg-indigo-700 font-medium transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            Add Wallet
                        </a>
                        @if($wallets->count() > 2)
                        <a href="{{ route('wallets.index') }}" class="ml-2 text-sm text-gray-500 hover:text-gray-700 font-medium whitespace-nowrap">View All &rarr;</a>
                        @endif
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($wallets as $index => $wallet)
                        <div x-show="{{ $wallets->count() > 2 ? $index .' >= slide && '. $index .' < slide + 2' : 'true' }}"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             class="relative overflow-hidden rounded-2xl p-6 shadow-md hover:shadow-lg transition-all text-white h-48 flex flex-col justify-between"
                             style="background-color: {{ $wallet->color ?? '#3b82f6' }}; {{ ($index >= 2) ? 'display: none;' : '' }}"> <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                            
                            <div class="relative z-10 flex justify-between items-start">
                                <div>
                                    <p class="text-white/80 text-sm font-medium">{{ $wallet->name }}</p>
                                    <div class="mt-2 flex items-baseline gap-2">
                                        <span class="text-sm opacity-80">Rp</span>
                                        <span x-show="showBalance" class="text-2xl font-bold">
                                            {{ number_format($wallet->balance, 0, ',', '.') }}
                                        </span>
                                        <span x-show="!showBalance" style="display: none;" class="text-2xl font-bold tracking-widest">•••••••</span>
                                    </div>
                                </div>
                                <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                                </div>
                            </div>
                            
                            <div class="relative z-10 flex justify-between items-end">
                                <p class="text-xs text-white/70">{{ ucfirst($wallet->type) ?? 'Wallet' }}</p>
                                <p class="text-xs text-white/90 font-mono tracking-widest">**** {{ rand(1000, 9999) }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-10 bg-white rounded-2xl border-2 border-dashed border-gray-300">
                            <p class="text-gray-500">No wallets found.</p>
                            <p class="text-xs text-gray-400 mt-1">Create your first wallet to start tracking.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">Recent Transactions</h3>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($recentTransactions as $transaction)
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50 transition-colors gap-4 sm:gap-0">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center text-xl shadow-sm
                                    {{ $transaction->type == 'income' ? 'bg-green-50 text-green-600' : ($transaction->type == 'expense' ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-blue-600') }}">
                                    {{ $transaction->category->icon ?? ($transaction->type == 'income' ? '💰' : '💸') }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-gray-900 truncate">
                                        {{ $transaction->description ?? ($transaction->category->name ?? 'Transaction') }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $transaction->category->name ?? 'General' }} • {{ $transaction->date->format('d M, Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-left sm:text-right pl-16 sm:pl-0">
                                <p class="text-sm font-bold {{ $transaction->type == 'income' ? 'text-green-600' : 'text-gray-900' }}">
                                    {{ $transaction->type == 'income' ? '+' : '-' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $transaction->wallet->name ?? 'Unknown Wallet' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <p class="text-gray-500">No transactions recorded yet.</p>
                        </div>
                    @endforelse
                </div>
                @if($recentTransactions->count() > 0)
                <div class="p-4 bg-gray-50 rounded-b-2xl border-t border-gray-100 text-center">
                    <a href="#" class="text-sm text-indigo-600 font-medium hover:text-indigo-800">View Full History</a>
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>