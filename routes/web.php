<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ChatController;
use App\Models\Chatbot;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

Route::get('/notifikasi', function () {

    $notifikasi = \App\Models\Notifikasi::where(
        'user_id',
        Auth::id()
    )->latest()->get();

    \App\Models\Notifikasi::where(
        'user_id',
        Auth::id()
    )->update([
        'is_read' => true
    ]);

    return view(
        'notifikasi.index',
        compact('notifikasi')
    );

})->middleware('auth')->name('notifikasi');

Route::get('/admin/chatbot', function () {

    $chatbot = Chatbot::latest()->get();

    return view(
        'admin.chatbot',
        compact('chatbot')
    );

})->middleware('auth');

Route::post('/admin/chatbot/store', function () {

    Chatbot::create([
        'keyword' => request('keyword'),
        'jawaban' => request('jawaban')
    ]);

    return back()->with(
        'success',
        'FAQ berhasil ditambahkan'
    );

})->middleware('auth');

Route::post('/admin/chatbot/delete/{id}', function ($id) {

    Chatbot::findOrFail($id)->delete();

    return back()->with(
        'success',
        'FAQ berhasil dihapus'
    );

})->middleware('auth');
/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return redirect('/dashboard');

});

/*
|--------------------------------------------------------------------------
| SEMUA HALAMAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        return view('dashboard.index');

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', function () {

    return view('profile.index');

})->name('profile');

Route::post('/profile/update', function (\Illuminate\Http\Request $request) {

    $user = Auth::user();

    $request->validate([
        'name' => 'required',
        'nim' => 'required',
        'email' => 'required|email'
    ]);

    $user->update([
        'name' => $request->name,
        'nim' => $request->nim,
        'email' => $request->email
    ]);

    return back()->with(
        'success',
        'Profil berhasil diperbarui'
    );

})->middleware('auth')->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | BUAT LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::get('/buat-laporan', function () {

    return view('laporan.create');

})->name('laporan.create');

    /*
    |--------------------------------------------------------------------------
    | SIMPAN LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::post('/laporan/store',
        [LaporanController::class, 'store']
    )->name('laporan.store');

    /*
    |--------------------------------------------------------------------------
    | STATUS LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::get('/status-laporan',
    [LaporanController::class, 'index']
)->name('laporan.status');

    /*
    |--------------------------------------------------------------------------
    | PENGUMUMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/pengumuman', function () {

        $pengumuman = App\Models\Pengumuman::latest()
            ->get();

        return view('pengumuman.index',
            compact('pengumuman')
        );

    });

    /*
    |--------------------------------------------------------------------------
    | CHAT BOT
    |--------------------------------------------------------------------------
    */

   Route::get('/chat-admin',
    [ChatController::class, 'index']
)->name('chat.index');

    Route::post('/chat-admin/store',
        [ChatController::class, 'store']
    )->name('chat.store');

     /*
    |--------------------------------------------------------------------------
    | SARPRAS
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/chat',
        [ChatController::class, 'admin']
    );

    Route::post('/admin/chat/{id}',
        [ChatController::class, 'balas']
    )->name('admin.chat.balas');

    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/dashboard', function () {

        $totalUser = App\Models\User::count();

        $totalLaporan = App\Models\Laporan::count();

        $laporanTerbaru = App\Models\Laporan::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(

            'totalUser',
            'totalLaporan',
            'laporanTerbaru'

        ));

    });

    /*
    |--------------------------------------------------------------------------
    | APPROVAL LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/laporan', function () {

        $laporan = App\Models\Laporan::latest()
            ->get();

        return view('admin.laporan',
            compact('laporan')
        );

    })->name('admin.laporan');
    

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS LAPORAN
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/laporan/{id}/status',
        function ($id) {

            $laporan = App\Models\Laporan::findOrFail($id);

            $laporan->status = request('status');

            $laporan->save();

            \App\Models\Notifikasi::create([

            'user_id' => $laporan->user_id,

            'judul' => 'Status Laporan',

            'pesan' => 'Laporan "' .
                    $laporan->judul .
                    '" telah ' .
                    $laporan->status,

            'tipe' => 'laporan'

        ]);

            return back()->with(
                'success',
                'Status laporan berhasil diperbarui'
            );

        }
    )->name('admin.laporan.status');

    /*
    |--------------------------------------------------------------------------
    | ADMIN PENGUMUMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/pengumuman', function () {

        $pengumuman = App\Models\Pengumuman::latest()
            ->get();

        return view('admin.pengumuman',
            compact('pengumuman')
        );

    });

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGUMUMAN
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/pengumuman/store',
    function (\Illuminate\Http\Request $request) {

        $pengumuman = App\Models\Pengumuman::create([

    'judul' => $request->judul,

    'isi' => $request->isi,

    ]);

    $mahasiswa = App\Models\User::where(
    'role',
    'mahasiswa'
        )->get();

        foreach ($mahasiswa as $user) {

            \App\Models\Notifikasi::create([

                'user_id' => $user->id,

                'judul' => 'Pengumuman Baru',

                'pesan' => $pengumuman->judul,

                'tipe' => 'pengumuman'

            ]);
        }
        return back()->with(
            'success',
            'Pengumuman berhasil dibuat'
        );

    }
)->name('pengumuman.store');

    /*
    |--------------------------------------------------------------------------
    | HAPUS PENGUMUMAN
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/pengumuman/{id}/delete',
        function ($id) {

            $pengumuman = App\Models\Pengumuman::findOrFail($id);

            $pengumuman->delete();

            return back()->with(
                'success',
                'Pengumuman berhasil dihapus'
            );

        }
    )->name('pengumuman.delete');

});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
