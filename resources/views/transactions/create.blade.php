<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8">
                
                <form method="POST" action="{{ route('transactions.store') }}" 
                      x-data="{ type: '{{ $type }}' }">
                    @csrf

                    <div class="grid grid-cols-2 gap-4 mb-8 bg-gray-100 p-1.5 rounded-xl">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="income" x-model="type" class="peer sr-only">
                            <div class="text-center py-2.5 rounded-lg transition-all font-bold text-gray-500 peer-checked:bg-white peer-checked:text-green-600 peer-checked:shadow-sm">
                                Income
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="expense" x-model="type" class="peer sr-only">
                            <div class="text-center py-2.5 rounded-lg transition-all font-bold text-gray-500 peer-checked:bg-white peer-checked:text-red-600 peer-checked:shadow-sm">
                                Expense
                            </div>
                        </label>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-bold">Rp</span>
                                </div>
                                <input type="number" name="amount" required min="1000"
                                       class="pl-12 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 text-lg font-semibold" 
                                       placeholder="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                                   class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2.5">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Wallet</label>
                            <select name="wallet_id" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2.5">
                                @foreach($wallets as $wallet)
                                    <option value="{{ $wallet->id }}">{{ $wallet->name }} (Rp {{ number_format($wallet->balance, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select name="category_id" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2.5">
                                <optgroup label="Income Categories" x-show="type === 'income'">
                                    @foreach($categories->where('type', 'income') as $cat)
                                        <option value="{{ $cat->id }}" x-show="type === 'income'">{{ $cat->icon }} {{ $cat->name }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Expense Categories" x-show="type === 'expense'">
                                    @foreach($categories->where('type', 'expense') as $cat)
                                        <option value="{{ $cat->id }}" x-show="type === 'expense'">{{ $cat->icon }} {{ $cat->name }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                            <textarea name="description" rows="2" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Optional..."></textarea>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" 
                                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white transition-all focus:outline-none focus:ring-2 focus:ring-offset-2"
                                :class="type === 'income' ? 'bg-green-600 hover:bg-green-700 focus:ring-green-500' : 'bg-red-600 hover:bg-red-700 focus:ring-red-500'">
                            <span x-text="type === 'income' ? 'Save Income' : 'Save Expense'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>