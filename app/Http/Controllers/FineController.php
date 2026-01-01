<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class FineController extends Controller
{
    public function index(){
        $fines = Fine::with(['details', 'carReturn.rental', 'carReturn.rental.customer'])
                    ->orderBy('is_paid', 'asc')
                    ->get();
        return view('fines.index', compact('fines'));
    }

    public function show(Fine $fine){
        $fine->load(['details', 'carReturn.rental', 'carReturn.rental.customer']);
        return view('fines.show', compact('fine'));
    }

    public function store(Request $request, Fine $fine){
        $request->validate([
            'image' => 'required|file',
        ]);
        try{
            if($request->hasFile('image')){
                $file = $request->file('image')->store('fine_images', 'public');
            }
            $fine->update([
                'is_paid' => true,
                'paid_at' => now(),
                'paid_file' => $file ?? null,
            ]);
            $rental = $fine->carReturn->rental;
            $rental->update(['status' => 'completed']);
            Alert::success('SUKSES', 'Pembayaran berhasil! Transaksi selesai!');
            return back();
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    public function printFine(Fine $fine)
    {
        $fine->load([
            'details',
            'carReturn.rental.car.brand',
            'carReturn.rental.customer',
            'carReturn.rental.staff'
        ]);
        $rental = $fine->carReturn->rental;

        $pdf = Pdf::loadView('fines.struk', [
            'fine'    => $fine,
            'rental'  => $rental,
            'car'     => $rental->car,
            'customer' => $rental->customer,
            'staff'   => $rental->staff,
        ])->setPaper('a5', 'portrait');

        return $pdf->stream('Kwitansi_Denda_' . $rental->rental_code . '.pdf');
    }
}