<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Yakin ingin hapus?";
        $text = "Data tidak bisa dikembalikan!";
        confirmDelete($title, $text);
        $brands = Brand::all();
        return view('brands.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required|min:1',
            'country' => 'required'
        ]);

        try{
            $credentials['slug'] = Str::slug($credentials['name']);
            Brand::create($credentials);
            Alert::success('SUKSES', 'Kategori Berhasil ditambahkan!');
            return redirect()->route('brands.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Nama sudah sigunakan!');
            return back()->withErrors(['name' => 'Nama sudah digunakan!'])->onlyInput('name');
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
    public function edit(Brand $brand)
    {
        return view('brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        if($brand->name === $request->name) {
            Alert::success('SUKSES', 'Kategori Berhasil diubah!');
            return redirect()->route('brands.index');
        }
        $credentials = $request->validate([
            'name' => 'required|min:1',
            'country' => 'required'
        ]);

        try{

            $credentials['slug'] = Str::slug($credentials['name']);
            $brand->update($credentials);

            Alert::success('SUKSES', 'Kategori Berhasil diubah!');
            return redirect()->route('brands.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Nama sudah sigunakan!');
            return back()->withErrors(['name' => 'Nama sudah digunakan!'])->onlyInput('name');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        try{
            $brand->delete();
            Alert::success('SUKSES', 'Kategori Berhasil dihapus!');
            return redirect()->route('brands.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
