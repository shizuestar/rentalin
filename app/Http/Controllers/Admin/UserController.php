<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Yakin ingin hapus?";
        $text = "Data tidak bisa dikembalikan!";
        confirmDelete($title, $text);
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,staff',
        ]);

        try{
            User::create($credentials);
            Alert::success('SUKSES', 'User Berhasil ditambahkan!');
            return redirect()->route('admin.users.index');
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
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $credentials = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required|in:admin,staff',
        ]);

        try{
            if($request->filled('password')) $credentials['password'] = $request->password;
            $user->update($credentials);
            Alert::success('SUKSES', 'User Berhasil diperbarui!');
            return redirect()->route('admin.users.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try{
            $user->delete();
            Alert::success('SUKSES', 'User Berhasil dihapus!');
            return redirect()->route('admin.users.index');
        } catch(\Exception $e){
            Alert::error('ERROR', 'Terjadi Kesalahan: ' . $e->getMessage());
            return back();
        }
    }
}
