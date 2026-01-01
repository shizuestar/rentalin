<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Yakin ingin hapus?";
        $text = "Data tidak bisa dikembalikan!";
        confirmDelete($title, $text);
        $cars = Car::all();
        return view('cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        return view('cars.create', compact('brands', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $credentials = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'model' => 'required',
            'color' => 'required',
            'year' => 'required',
            'transamission' => 'required|in:manual,automatic',
            'plate_number' => 'required|unique:cars,plate_number',
            'description' => 'nullable',
            'status' => 'required|in:available,rented,inactive',
            'price' => 'required|numeric|min:1',
            'image' => 'required',
        ]);

        try{
            if($request->hasFile('image')){
                $file = $request->file('image')->store('cars', 'public');
                $credentials['image'] = $file;
            }
            $credentials['car_code'] = 'M' . random_int(1000, 9999);
            Car::create($credentials);
            Alert::success('SUKSES', 'Mobil Berhasil ditambahkan!');
            return redirect()->route('cars.index');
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
    public function edit(Car $car)
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        return view('cars.edit', compact('brands', 'categories', 'car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        $credentials = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'model' => 'required',
            'color' => 'required',
            'year' => 'required',
            'transamission' => 'required|in:manual,automatic',
            'plate_number' => 'required|unique:cars,plate_number,' . $car->id,
            'description' => 'nullable',
            'status' => 'required|in:available,rented,inactive',
            'price' => 'required|numeric|min:1',
        ]);
        try{
            if($request->hasFile('image')){
                if(Storage::disk('public')->exists($car->image)){
                    Storage::disk('public')->delete($car->image);
                }
                $file = $request->file('image')->store('cars', 'public');
                $credentials['image'] = $file;
            }
            $car->update($credentials);
            Alert::success('SUKSES', 'Mobil Berhasil diperbarui!');
            return redirect()->route('cars.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        try{
            if(Storage::disk('public')->exists($car->image)){
                Storage::disk('public')->delete($car->image);
            }
            $car->delete();
            Alert::success('SUKSES', 'Mobil Berhasil dihapus!');
            return redirect()->route('cars.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
