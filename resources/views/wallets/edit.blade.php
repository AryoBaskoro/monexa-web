<x-app-layout>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8">
                
                <form method="POST" action="{{ route('wallets.update', $wallet) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Wallet Name</label>
                            <input type="text" name="name" value="{{ old('name', $wallet->name) }}" required
                                   class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                            <select name="type" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 bg-white">
                                @foreach(['Bank', 'E-Wallet', 'Cash', 'Credit Card', 'Other'] as $option)
                                    <option value="{{ $option }}" {{ $wallet->type == $option ? 'selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Balance</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-bold">Rp</span>
                                </div>
                                <input type="number" name="balance" value="{{ old('balance', $wallet->balance) }}" required
                                       class="pl-12 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 font-semibold text-lg">
                            </div>
                            <p class="text-xs text-yellow-600 mt-2 bg-yellow-50 p-2 rounded-lg border border-yellow-100">
                                ⚠️ <strong>Note:</strong> Editing balance manually here will not record a transaction history. Only do this for corrections.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Card Color</label>
                            <div class="flex gap-4 items-center">
                                <input type="color" name="color" value="{{ old('color', $wallet->color) }}" class="h-12 w-20 p-1 bg-white border border-gray-200 rounded-lg cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-4">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white py-3 rounded-xl font-bold shadow-sm hover:bg-indigo-700 transition-colors">
                            Update Wallet
                        </button>
                        <a href="{{ route('wallets.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>