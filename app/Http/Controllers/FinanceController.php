<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class FinanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Yakin ingin hapus?";
        $text = "Data tidak bisa dikembalikan!";
        confirmDelete($title, $text);
        if(Auth::user()->role === 'staff') {
            $finances = Finance::where('user_id', Auth::user()->id)
                                ->with(['user'])
                                ->latest()
                                ->get();
        } else{
            $finances = Finance::with(['user'])->latest()->get();
        }
        return view('finances.index', compact('finances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finances.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'title' => 'required|min:1',
            'amount' => 'required|min:1',
            'type' => 'required|in:expense,income',
            'description' => 'required',
            'date' => 'required|date'
        ]);

        try{
            $credentials['user_id'] = Auth::user()->id;
            Finance::create($credentials);
            Alert::success('SUKSES', 'Keuangan Berhasil ditambahkan!');
            return redirect()->route('finances.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Finance $finance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Finance $finance)
    {
        return view('finances.edit', compact('finance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Finance $finance)
    {
        $credentials = $request->validate([
            'title' => 'required|min:1',
            'amount' => 'required|min:1',
            'type' => 'required|in:expense,income',
            'description' => 'required',
            'date' => 'required|date'
        ]);

        try{
            $finance->update($credentials);
            Alert::success('SUKSES', 'Keuangan Berhasil diperbarui!');
            return redirect()->route('finances.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Finance $finance)
    {
        try{
            $finance->delete();
            Alert::success('SUKSES', 'Keuangan Berhasil dihapus!');
            return redirect()->route('finances.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
