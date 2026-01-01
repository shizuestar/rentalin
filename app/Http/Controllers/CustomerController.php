<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CustomerController extends Controller
{
    public function index()
    {
        $title = "Yakin ingin hapus?";
        $text = "Data tidak bisa dikembalikan!";
        confirmDelete($title, $text);
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'no_ktp' => 'required',
        ]);

        try{
            Customer::create($credentials);
            Alert::success('SUKSES', 'Customer Berhasil ditambahkan!');
            return redirect()->route('customers.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $credentials = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'no_ktp' => 'required',
        ]);

        try{
            $customer->update($credentials);
            Alert::success('SUKSES', 'Customer Berhasil diperbarui!');
            return redirect()->route('customers.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        try{
            $customer->delete();
            Alert::success('SUKSES', 'Customer Berhasil dihapus!');
            return redirect()->route('customers.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
