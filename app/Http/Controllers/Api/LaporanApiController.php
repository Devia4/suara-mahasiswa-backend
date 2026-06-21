<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\User;
use App\Services\FirebaseNotificationService;
use App\Models\Notifikasi;

class LaporanApiController extends Controller

{
    public function index()
    {
        $laporan = Laporan::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $laporan
        ]);
    }

    public function store(Request $request)
    {
        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = time().'_'.$request->foto->getClientOriginalName();

            $request->foto->move(
                public_path('uploads'),
                $foto
            );
        }

        $laporan = Laporan::create([

            'user_id' => $request->user_id,
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'lokasi' => $request->lokasi,
            'status' => 'menunggu'

        ]);

        $admins = User::where('role', 'admin')->get();

    foreach ($admins as $admin) {

        // Simpan ke database
        \Log::info('NOTIFIKASI DIJALANKAN');
        Notifikasi::create([
            'user_id' => $admin->id,
            'judul'   => 'Laporan Baru',
            'pesan'   => 'Ada laporan baru dari mahasiswa',
            'tipe'    => 'laporan',
        ]);

        // Kirim Firebase
        if ($admin->fcm_token) {
            FirebaseNotificationService::send(
                $admin->fcm_token,
                'Laporan Baru',
                'Ada laporan baru dari mahasiswa'
            );
        }
    }

        return response()->json([
            'status' => true,
            'message' => 'Laporan berhasil dikirim',
            'data' => $laporan
        ]);
    }
}