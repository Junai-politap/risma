<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Schema;

class FasilitasUtamaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $search = $request->search;

        // Ambil semua kolom kecuali yang tidak perlu dicari
        $columns = collect(Schema::getColumnListing('fasilitas'))
            ->reject(function ($column) {
                return in_array($column, [
                    'id',
                    'created_at',
                    'updated_at',
                    
                ]);
            });

         $data['list_fasilitas'] = Fasilitas::where('jenis_fasilitas', 'Fasilitas Utama')
        ->when($search, function ($query) use ($search, $columns) {

                $query->where(function ($q) use ($search, $columns) {

                    foreach ($columns as $column) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }

                });

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('backend.fasilitas.utama.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.fasilitas.utama.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fasilitas = New Fasilitas();
        $fasilitas->nama = request('nama');
        $fasilitas->kapasitas = request('kapasitas');
        $fasilitas->jenis_fasilitas = 'Fasilitas Utama';
        $fasilitas->deskripsi = request('deskripsi');
        $fasilitas->status = request('status');
        $fasilitas->handleUploadPoto();
        $fasilitas->save();

        return redirect('backend/fasilitas-utama')->with('success', 'Data Berhasil di Simpan');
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
