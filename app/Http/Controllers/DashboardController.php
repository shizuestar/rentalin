<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Rental;
use App\Models\Finance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $week = Carbon::now()->subWeek();
        $month = Carbon::now()->subMonth();
        $thisMonth = [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()];

        $todayRental = Rental::whereDate('rent_date', $today)->count();
        $weekRental = Rental::whereBetween('rent_date', [$week, $today])->count();
        $monthRental = Rental::whereBetween('rent_date', [$month, $today])->count();
        $rentalCount = Rental::all()->count();

        $latestRental = Rental::with('car.brand', 'customer', 'staff')
            ->orderByRaw("CASE status
                                    WHEN 'paid' THEN 1
                                    WHEN 'rented' THEN 2
                                    WHEN 'returned' THEN 3
                                    WHEN 'completed' THEN 4
                                    WHEN 'canceled' THEN 5
                                ELSE 6
                                END
                            ")
            ->orderBy('rent_date', 'desc')
            ->take(5)
            ->get();

        $baseFinanceQuery = Finance::whereBetween('date', $thisMonth)
            ->when($user->role === 'staff', function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            });

        $totalIncome = (clone $baseFinanceQuery)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $baseFinanceQuery)->where('type', 'expense')->sum('amount');
        return view('dashboard', compact(
            'todayRental', 'weekRental', 'monthRental', 'rentalCount', 
            'latestRental', 'totalIncome', 'totalExpense'
        ));
    }
}
