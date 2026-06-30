<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('auth.register');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $pengguna = Pengguna::find(request('nik'));
		if($pengguna) return back()->with('success', 'Anda Sudah Memiliki Akun');

        $pengguna = new Pengguna();
        $pengguna->nik = request('nik');
        $pengguna->nama = request('nama');
        $pengguna->username = request('username');
        $pengguna->password = request('password');
        $pengguna->tanggal_lahir = request('tanggal_lahir');
        $pengguna->tempat_lahir = request('tempat_lahir');
        $pengguna->alamat = request('alamat');
        $pengguna->no_hp = request('no_hp');
        $pengguna->handleUploadPoto();
        $pengguna->status = '1';
        $pengguna->save();

        return redirect('login')->with('success', 'Registrasi Berhasil, Silahkan Tunggu Konfirmasi Admin');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
