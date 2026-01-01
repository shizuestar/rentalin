<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fine;
use App\Models\Rental;
use App\Models\Finance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.report.report_all');
    }

    public function storeProfit(Request $request)
    {
        $request->validate([
            'start_date_profit' => 'required|date',
            'end_date_profit' => 'required|date',
        ]);

        try {
            $start = $request->start_date_profit;
            $end   = $request->end_date_profit;

            /* ================= RENTAL ================= */
            $rentalQuery = Rental::whereIn('status', ['returned', 'completed'])
                ->whereBetween('rent_date', [$start, $end]);

            $rentalCount = $rentalQuery->count();
            $rentalTotal = $rentalQuery->sum('amount');

            /* ================= DENDA ================= */
            $fineQuery = Fine::whereBetween('created_at', [$start, $end]);

            $fineCount = $fineQuery->count();
            $fineTotal = $fineQuery->sum('fines_total');

            /* ================= FINANCE ================= */
            $financeIncomeQuery = Finance::where('type', 'income')
                ->whereBetween('date', [$start, $end]);

            $financeExpenseQuery = Finance::where('type', 'expense')
                ->whereBetween('date', [$start, $end]);

            $financeIncomeCount = $financeIncomeQuery->count();
            $financeExpenseCount = $financeExpenseQuery->count();

            $financeIncomeTotal = $financeIncomeQuery->sum('amount');
            $financeExpenseTotal = $financeExpenseQuery->sum('amount');

            $financeNetTotal = $financeIncomeTotal - $financeExpenseTotal;

            /* ================= RINGKASAN ================= */
            $totalIncome = $rentalTotal + $fineTotal + $financeIncomeTotal;
            $profit = $totalIncome - $financeExpenseTotal;

            $data = [
                'start' => $start,
                'end' => $end,

                // Rental
                'rentalCount' => $rentalCount,
                'rentalTotal' => $rentalTotal,

                // Fine
                'fineCount' => $fineCount,
                'fineTotal' => $fineTotal,

                // Finance
                'financeIncomeCount' => $financeIncomeCount,
                'financeExpenseCount' => $financeExpenseCount,
                'financeIncomeTotal' => $financeIncomeTotal,
                'financeExpenseTotal' => $financeExpenseTotal,
                'financeNetTotal' => $financeNetTotal,

                // Summary
                'totalIncome' => $totalIncome,
                'profit' => $profit,
            ];

            $pdf = Pdf::loadView('admin.report.template_report_profit', $data);
            return $pdf->stream(
                'Ringkasan_Laporan_Keuangan_' . $start . '_sd_' . $end . '.pdf'
            );
        } catch (\Exception $e) {
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    public function storeRental(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        try {
            $start = $request->start_date;
            $end   = $request->end_date;

            $rentals = Rental::with('car.brand', 'customer')
                ->whereIn('status', ['returned', 'completed'])
                ->whereBetween('rent_date', [$start, $end])
                ->get();

            $totalRentalIncome = $rentals->sum('amount');

            $data = [
                'start' => $start,
                'end' => $end,
                'rentals' => $rentals,
                'totalRentalIncome' => $totalRentalIncome,
            ];

            $pdf = Pdf::loadView('admin.report.template_report_rental', $data);
            return $pdf->stream(
                'Laporan_Rental_' . $start . '_sd_' . $end . '.pdf'
            );
        } catch (\Exception $e) {
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    public function storeFine(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        try {
            $start = $request->start_date;
            $end   = $request->end_date;

            $fines = Fine::with('carReturn.rental.customer')
                ->whereBetween('created_at', [$start, $end])
                ->get();

            $totalFineIncome = $fines->sum('fines_total');

            $data = [
                'start' => $start,
                'end' => $end,
                'fines' => $fines,
                'totalFineIncome' => $totalFineIncome,
            ];

            $pdf = Pdf::loadView('admin.report.template_report_fine', $data);
            return $pdf->stream(
                'Laporan_Denda_' . $start . '_sd_' . $end . '.pdf'
            );
        } catch (\Exception $e) {
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    public function storeFinance(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        try {
            $start = $request->start_date;
            $end   = $request->end_date;

            $finances = Finance::whereBetween('date', [$start, $end])->get();
            $totalIncome  = $finances->where('type', 'income')->sum('amount');
            $totalExpense = $finances->where('type', 'expense')->sum('amount');
            $netTotal = $totalIncome - $totalExpense;

            $data = [
                'start' => $start,
                'end' => $end,
                'finances' => $finances,
                'totalIncome' => $totalIncome,
                'totalExpense' => $totalExpense,
                'netTotal' => $netTotal,
            ];

            $pdf = Pdf::loadView('admin.report.template_report_finance', $data);
            return $pdf->stream(
                'Laporan_Catatan_Keuangan_' . $start . '_sd_' . $end . '.pdf'
            );
        } catch (\Exception $e) {
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
