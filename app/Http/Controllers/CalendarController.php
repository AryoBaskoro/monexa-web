<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('month') ? Carbon::parse($request->input('month')) : Carbon::now();
        
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();

        $transactions = Transaction::where('user_id', Auth::id())
            ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->with(['category', 'wallet'])
            ->get()
            ->groupBy(function($item) {
                return $item->date->format('Y-m-d'); 
            });

        $startOfCalendar = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY); 
        $endOfCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        $calendar = [];
        $currentDay = $startOfCalendar->copy();

        while ($currentDay <= $endOfCalendar) {
            $dateString = $currentDay->format('Y-m-d');
            
            $dayTransactions = $transactions->has($dateString) ? $transactions[$dateString] : collect([]);
            
            $totalIncome = $dayTransactions->where('type', 'income')->sum('amount');
            $totalExpense = $dayTransactions->where('type', 'expense')->sum('amount') 
                            + $dayTransactions->where('type', 'transfer')->sum('amount'); // Transfer dianggap keluar dr wallet asal

            $calendar[] = [
                'date' => $currentDay->format('Y-m-d'),
                'day' => $currentDay->day,
                'isCurrentMonth' => $currentDay->month === $date->month,
                'isToday' => $currentDay->isToday(),
                'hasTransaction' => $dayTransactions->isNotEmpty(),
                'totalIncome' => $totalIncome,
                'totalExpense' => $totalExpense,
                'transactions' => $dayTransactions 
            ];

            $currentDay->addDay();
        }

        $prevMonth = $date->copy()->subMonth()->format('Y-m');
        $nextMonth = $date->copy()->addMonth()->format('Y-m');
        $currentMonthName = $date->translatedFormat('F Y');

        return view('calendar.index', compact('calendar', 'prevMonth', 'nextMonth', 'currentMonthName', 'date'));
    }
}