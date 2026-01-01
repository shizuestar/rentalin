<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Yakin ingin hapus?";
        $text = "Data tidak bisa dikembalikan!";
        confirmDelete($title, $text);
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required|min:1',
        ]);

        try{
            $credentials['slug'] = Str::slug($credentials['name']);
            Category::create($credentials);
            Alert::success('SUKSES', 'Kategori Berhasil ditambahkan!');
            return redirect()->route('categories.index');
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
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        if($category->name === $request->name) {
            Alert::success('SUKSES', 'Kategori Berhasil diubah!');
            return redirect()->route('categories.index');
        }
        $credentials = $request->validate([
            'name' => 'required|min:1',
        ]);

        try{

            $credentials['slug'] = Str::slug($credentials['name']);
            $category->update($credentials);

            Alert::success('SUKSES', 'Kategori Berhasil diubah!');
            return redirect()->route('categories.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Nama sudah sigunakan!');
            return back()->withErrors(['name' => 'Nama sudah digunakan!'])->onlyInput('name');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try{
            $category->delete();
            Alert::success('SUKSES', 'Kategori Berhasil dihapus!');
            return redirect()->route('categories.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
