<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Car;
use App\Models\Fine;
use App\Models\Rental;
use App\Models\CarReturn;
use App\Models\FineDetail;
use App\Models\ReturnFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class CarReturnController extends Controller
{
    public function index()
    {
        $car_returns = CarReturn::with([
            'car.brand',
            'rental.customer',
            'fine'
        ])->where(function ($query) {
            $query->whereHas('rental', function ($q) {
                $q->where('status', 'returned');
            })->orWhereHas('fine', function ($q) {
                $q->where('is_paid', false);
            });
        })->get();

        return view('car_returns.index', compact('car_returns'));
    }

    public function create()
    {
        $rentals = Rental::where('status', 'rented')->get();
        return view('car_returns.create', compact('rentals'));
    }
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'rental_id' => 'required',
            'condition' => 'required|in:good,damaged,need_maintenance',
            'return_date' => 'required',
            'note' => 'required',
            'fines.*' => 'nullable',
            'images*' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            $rental = Rental::findOrFail($request->rental_id);
            $scheduleReturn = Carbon::parse($rental->return_date);
            $dateToday = $request->return_date;

            $lateDays = Carbon::parse($dateToday)->greaterThan($scheduleReturn) ? floor(Carbon::parse($scheduleReturn)->diffInDays($dateToday)) : 0;

            $lateFine = $rental->car->price * $lateDays;

            $returnCar = CarReturn::create([
                'rental_id' => $rental->id,
                'car_id' => $rental->car->id,
                'note' => $request->note,
                'is_late' => $lateDays > 0,
                'condition' => $request->condition,
                'return_date' => $request->return_date,
            ]);

            $fines = $request->fines ?? [];
            $manualFine = 0;
            foreach ($fines as $fineDetail) {
                if ($fineDetail['amount'] > 0) {
                    $manualFine += $fineDetail['amount'];
                }
            }
            $grandTotal = $manualFine + $lateFine;
            if ($grandTotal > 0) {
                $fine = Fine::create([
                    'car_return_id' => $returnCar->id,
                    'fines_total' => $grandTotal,
                    'is_paid' => false,
                    'paid_at' => null,
                    'paid_at' => null,
                    'paid_file' => null,
                ]);

                foreach ($fines as $fineDetail) {
                    if (!empty($fineDetail['amount'])) {
                        $fineDA = FineDetail::create([
                            'fine_id' => $fine->id,
                            'type' => $fineDetail['type'],
                            'amount' => $fineDetail['amount'],
                            'description' => $fineDetail['description']
                        ]);
                    }
                }

                if ($lateDays > 0) {
                    FineDetail::create([
                        'fine_id' => $fine->id,
                        'type' => 'late',
                        'amount' => $lateFine,
                        'description' => "Terlambat Mengembalikan mobil selama {$lateDays} hari",
                    ]);
                }
                $rental->update(['status' => 'returned']);
            } else {
                $rental->update(['status' => 'completed']);
            }
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('car_returns', 'public');
                    ReturnFile::create([
                        'car_return_id' => $returnCar->id,
                        'file_name' => $image->getClientOriginalName(),
                        'file_path' => $path,
                    ]);
                }
            }
            $rental->car->update(['status' => 'available']);
            DB::commit();
            Alert::success('SUKSES', 'Pengembalian Berhasil ditambahkan!');
            return redirect()->route('car_returns.index');
        } catch (\Exception $e) {
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
