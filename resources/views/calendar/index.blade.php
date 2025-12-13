<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen"
         x-data="{ 
            selectedDate: '{{ now()->format('Y-m-d') }}',
            selectedTransactions: [],
            calendarData: @js($calendar), // Inject data PHP ke JS
            
            // Fungsi saat tanggal diklik
            selectDay(dateString) {
                this.selectedDate = dateString;
                // Cari data transaksi dari array calendarData
                let dayData = this.calendarData.find(d => d.date === dateString);
                this.selectedTransactions = dayData ? dayData.transactions : [];
            },

            // Format Rupiah di JS
            formatRupiah(amount) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount);
            },

            // Format Tanggal
            formatDate(dateString) {
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                return new Date(dateString).toLocaleDateString('id-ID', options); // atau 'en-US'
            }
         }"
         x-init="selectDay('{{ now()->format('Y-m-d') }}')"> <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                
                <div class="lg:w-2/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6">
                        
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-gray-800">{{ $currentMonthName }}</h3>
                            <div class="flex space-x-2">
                                <a href="{{ route('calendar.index', ['month' => $prevMonth]) }}" class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </a>
                                <a href="{{ route('calendar.index', ['month' => $nextMonth]) }}" class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-7 gap-2 mb-2">
                            @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                                <div class="text-center text-xs font-semibold text-gray-400 uppercase py-2">{{ $day }}</div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-7 gap-2">
                            @foreach($calendar as $day)
                                <div @click="selectDay('{{ $day['date'] }}')" 
                                     class="relative h-24 sm:h-28 rounded-xl border transition-all cursor-pointer flex flex-col justify-between p-2
                                     {{ $day['isCurrentMonth'] ? 'bg-white' : 'bg-gray-50 text-gray-400' }}
                                     {{ $day['isToday'] ? 'ring-2 ring-indigo-500' : 'border-gray-100' }}
                                     hover:border-indigo-300 hover:shadow-sm"
                                     :class="{ 'ring-2 ring-indigo-500 bg-indigo-50': selectedDate === '{{ $day['date'] }}' }">
                                    
                                    <div class="flex justify-between items-start">
                                        <span class="text-sm font-semibold {{ $day['isToday'] ? 'bg-indigo-600 text-white w-6 h-6 rounded-full flex items-center justify-center' : '' }}">
                                            {{ $day['day'] }}
                                        </span>
                                    </div>

                                    <div class="flex flex-col gap-1 mt-1">
                                        @if($day['totalIncome'] > 0)
                                            <div class="flex items-center gap-1">
                                                <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
                                                <span class="text-[10px] text-green-600 font-medium hidden sm:block">+{{ number_format($day['totalIncome'] / 1000, 0) }}k</span>
                                            </div>
                                        @endif
                                        @if($day['totalExpense'] > 0)
                                            <div class="flex items-center gap-1">
                                                <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div>
                                                <span class="text-[10px] text-red-600 font-medium hidden sm:block">-{{ number_format($day['totalExpense'] / 1000, 0) }}k</span>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/3">
                    <div class="bg-white shadow-sm sm:rounded-2xl p-6 h-full border border-gray-100 sticky top-8">
                        
                        <h4 class="text-lg font-bold text-gray-800 mb-1" x-text="formatDate(selectedDate)"></h4>
                        <p class="text-sm text-gray-500 mb-6">Transaction Details</p>

                        <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                            
                            <template x-if="selectedTransactions.length === 0">
                                <div class="text-center py-10">
                                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-3">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">No transactions on this day.</p>
                                    <div class="mt-4">
                                        <a href="{{ route('transactions.create') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 uppercase tracking-wide">
                                            + Add New Entry
                                        </a>
                                    </div>
                                </div>
                            </template>

                            <template x-for="transaction in selectedTransactions" :key="transaction.id">
                                <div class="flex items-center justify-between p-3 rounded-xl border border-gray-50 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-sm"
                                             :class="{
                                                'bg-green-100 text-green-600': transaction.type === 'income',
                                                'bg-red-100 text-red-600': transaction.type === 'expense',
                                                'bg-blue-100 text-blue-600': transaction.type === 'transfer'
                                             }">
                                            <span x-text="transaction.category ? transaction.category.icon : (transaction.type === 'income' ? '💰' : '💸')"></span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900" x-text="transaction.description || (transaction.category ? transaction.category.name : 'Transfer')"></p>
                                            <p class="text-xs text-gray-500" x-text="transaction.wallet ? transaction.wallet.name : 'Unknown Wallet'"></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold" 
                                           :class="transaction.type === 'income' ? 'text-green-600' : 'text-gray-900'"
                                           x-text="(transaction.type === 'income' ? '+' : '-') + ' ' + formatRupiah(transaction.amount)">
                                        </p>
                                        <p class="text-[10px] text-gray-400 uppercase" x-text="transaction.type"></p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <template x-if="selectedTransactions.length > 0">
                            <div class="mt-6 pt-4 border-t border-gray-100">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-xs text-gray-500">Income</span>
                                    <span class="text-xs font-bold text-green-600" x-text="formatRupiah(selectedTransactions.filter(t => t.type === 'income').reduce((sum, t) => sum + Number(t.amount), 0))"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Expense</span>
                                    <span class="text-xs font-bold text-red-600" x-text="formatRupiah(selectedTransactions.filter(t => t.type !== 'income').reduce((sum, t) => sum + Number(t.amount), 0))"></span>
                                </div>
                            </div>
                        </template>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>