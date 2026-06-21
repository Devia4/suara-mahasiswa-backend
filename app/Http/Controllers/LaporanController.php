<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Notifikasi;

class LaporanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPIL STATUS LAPORAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $laporan = Laporan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('laporan.status',
            compact('laporan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN LAPORAN
    |--------------------------------------------------------------------------
    */

public function store(Request $request)
{
    $request->validate([

        'kategori' => 'required',
        'judul' => 'required',
        'deskripsi' => 'required',
        'lokasi' => 'required',

        'latitude' => 'nullable',
        'longitude' => 'nullable',

    ]);

    $foto = null;

    // FOTO DARI KAMERA
    if ($request->foto_base64) {

        $image = $request->foto_base64;

        $image = str_replace(
            'data:image/jpeg;base64,',
            '',
            $image
        );

        $image = str_replace(
            ' ',
            '+',
            $image
        );

        $namaFile =
            time() . '.jpg';

        file_put_contents(
            public_path('uploads/' . $namaFile),
            base64_decode($image)
        );

        $foto = $namaFile;
    }

    // FOTO DARI FILE BIASA
    elseif ($request->hasFile('foto')) {

        $foto =
            time() . '_' .
            $request->foto->getClientOriginalName();

        $request->foto->move(
            public_path('uploads'),
            $foto
        );
    }

    // NOTIFIKASI KE ADMIN

$admins = User::where('role', 'admin')->get();

foreach ($admins as $admin) {

    Notifikasi::create([

        'user_id' => $admin->id,

        'judul' => 'Laporan Baru',

        'pesan' =>
            Auth::user()->name .
            ' mengirim laporan baru',

        'tipe' => 'laporan',

        'is_read' => false,

    ]);
}
    Laporan::create([

        'user_id' => Auth::id(),

        'kategori' => $request->kategori,

        'judul' => $request->judul,

        'deskripsi' => $request->deskripsi,

        'foto' => $foto,

        'lokasi' => $request->lokasi,

        'latitude' => $request->latitude,

        'longitude' => $request->longitude,

        'status' => 'menunggu',

    ]);

    return redirect('/status-laporan')
        ->with(
            'success',
            'Laporan berhasil dikirim'
        );
    }
}
