<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Car;
use App\Models\Rental;
use App\Models\Customer;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with('car.brand', 'customer', 'staff')
            ->orderByRaw("
            CASE status
                WHEN 'paid' THEN 1
                WHEN 'rented' THEN 2
                WHEN 'returned' THEN 3
                WHEN 'completed' THEN 4
                WHEN 'canceled' THEN 5
                ELSE 6
            END
        ")
            ->orderBy('rent_date', 'desc')
            ->get();
        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        $cars = Car::whereIn('status', ['available', 'rented'])->orderBy('model')->get();
        $customers = Customer::all();
        return view('rentals.create', compact('cars', 'customers'));
    }

    public function show(Rental $rental)
    {
        $title = 'Batalkan Rental?';
        $text = "Status akan diubah menjadi Canceled dan mobil akan tersedia kembali.";
        confirmDelete($title, $text);
        $rental->load([
            'car.brand',
            'customer',
            'staff',
            'payment',
            'carReturn.files',
            'carReturn.fine.details'
        ]);
        return view('rentals.show', compact('rental'));
    }

    public function setRented(Request $request)
    {
        $rental = Rental::where('rental_code', $request->rental_code)->first();
        try {
            $rental->update(['status' => 'rented']);
            $rental->car->update(['status' => 'rented']);
            Alert::success('SUKSES', 'Berhasil mengubah status Rental!');
            return redirect()->route('rentals.index');
        } catch (\Exception $e) {
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    public function setCanceled(Rental $rental)
    {
        if (!$rental || $rental->status !== 'paid') {
            Alert::error('Gagal', 'Hanya transaksi berstatus Paid yang bisa dibatalkan.');
            return back();
        }

        DB::beginTransaction();
        try {
            $rental->update(['status' => 'canceled']);

            DB::commit();
            Alert::success('SUKSES', 'Pemesanan berhasil dibatalkan!');
            return redirect()->route('rentals.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'customer_id' => 'required|exists:customers,id',
            'rent_date' => 'required|date',
            'return_date' => 'required|date',
            'payment_method' => 'required|in:cash,transfer',
            'payment_file' => 'required',
        ]);
        $conflic = Rental::where('car_id', $request->car_id)
            ->whereIn('status', ['paid', 'rented'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('rent_date', [$request->rent_date, $request->return_date])
                    ->orWhereBetween('return_date', [$request->rent_date, $request->return_date])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('rent_date', '<=', $request->rent_date)
                            ->Where('return_date', '>=', $request->return_date);
                    });
            })->exists();
        if ($conflic) {
            Alert::warning('Perhatian', 'Mobil yang dipilih sudah dipinjam pada tanggal tersebut!');
            return back();
        }
        DB::beginTransaction();
        try {
            $car = Car::findOrFail($request->car_id);
            $days = Carbon::parse($request->rent_date)->diffInDays(Carbon::parse($request->return_date)) + 1;
            $total = $car->price * $days;
            $rental = Rental::create([
                'car_id' => $car->id,
                'customer_id' => $request->customer_id,
                'staff_id' => Auth::user()->id,
                'rental_code' => 'TRX' . date_format(now(), 'md') . Str::upper(Str::random(5)),
                'rent_date' => $request->rent_date,
                'return_date' => $request->return_date,
                'amount' => $total,
                'status' => 'paid',
            ]);

            if ($request->hasFile('payment_file')) {
                $name = $request->file('payment_file')->getClientOriginalName();
                $file = $request->file('payment_file')->store('payments', 'public');
                $payment = Payment::create([
                    'rental_id' => $rental->id,
                    'payment_method' => $request->payment_method,
                    'image_name' => $name,
                    'image_path' => $file,
                ]);
            }
            DB::commit();

            return redirect()->route('rentals.struk', $rental->rental_code);
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    public function struk(Rental $rental)
    {
        $rental->load(['car.brand', 'customer', 'payment']);

        $days = Carbon::parse($rental->rent_date)
            ->diffInDays(Carbon::parse($rental->return_date)) + 1;

        $pdf = Pdf::loadView('rentals.struk', [
            'rental'  => $rental,
            'days'    => $days,
            'total'   => $rental->amount,
            'payment' => $rental->payment,
        ])->setPaper('a5', 'portrait');

        return $pdf->stream('Bukti_Booking_' . $rental->rental_code . '.pdf');
    }
}
