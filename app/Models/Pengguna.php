<?php

namespace App\Models;


use App\Models\ModelAuthenticate;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Pengguna extends ModelAuthenticate
{

	public $table = "pengguna";
    protected $primaryKey = 'nik';
	public $incrementing = false;

	function handleUploadPoto()
    {
        {
        if (request()->hasFile('foto')) {

            // Hapus foto lama
            if ($this->foto) {

                // app/pengguna/foto.jpg -> pengguna/foto.jpg
                $oldFile = str_replace('app/', '', $this->foto);

                if (Storage::exists($oldFile)) {
                    Storage::delete($oldFile);
                }
            }

            // Upload foto baru
            $foto = request()->file('foto');

            $destination = "pengguna";

            $randomStr = Str::random(5);

            $filename = time() . "-" . $randomStr . "." . $foto->extension();

            $url = $foto->storeAs($destination, $filename);

            $this->foto = "app/" . $url;
        }
    }
    }

    public function Booking()
    {
        return $this->belongsTo(Booking::class, 'nik');
    }

    public function Ulasan()
    {
        return $this->belongsTo(Ulasan::class, 'nik');
    }

}