<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaporanApiController;
use App\Models\Pengumuman;
use App\Models\Laporan;
use App\Models\ChatAdmin;
use App\Models\Chatbot;
use App\Http\Controllers\Api\NotificationController;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use App\Services\FirebaseNotificationService;
use App\Models\User;
use App\Http\Controllers\Api\ProfileController;

Route::get('/notifikasi/{userId}', [NotificationController::class, 'getNotifikasi']);
Route::get('/notifikasi/unread/{userId}', [NotificationController::class, 'unreadCount']);
Route::put('/notifikasi/read/{id}', [NotificationController::class, 'readNotifikasi']);

Route::get('/profil/{id}', [ProfileController::class, 'show']);
Route::put('/profil/{id}', [ProfileController::class, 'update']);

Route::get('/test-notif', function () {

    $user = User::whereNotNull('fcm_token')
                ->latest()
                ->first();

    FirebaseNotificationService::send(
        $user->fcm_token,
        'Tes Notifikasi',
        'Notifikasi berhasil dikirim'
    );

    return response()->json([
        'success' => true,
        'user' => $user->id
    ]);
});

Route::post('/save-fcm-token', function (Request $request) {

    $request->validate([
        'user_id' => 'required',
        'fcm_token' => 'required'
    ]);

    \App\Models\User::where(
        'id',
        $request->user_id
    )->update([
        'fcm_token' => $request->fcm_token
    ]);

    return response()->json([
        'success' => true
    ]);
});

Route::post('/chat-admin', function (\Illuminate\Http\Request $request) {

    $pesan = strtolower($request->pertanyaan);

    $faq = Chatbot::all();

    $jawabanBot = null;

    foreach ($faq as $item) {

        if (str_contains($pesan, strtolower($item->keyword))) {

            $jawabanBot = $item->jawaban;
            break;
        }
    }

    if ($jawabanBot) {

        $chat = ChatAdmin::create([
            'user_id'    => $request->user_id,
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $jawabanBot,
            'status'     => 'selesai'
        ]);

    } else {

        $chat = ChatAdmin::create([
            'user_id'    => $request->user_id,
            'pertanyaan' => $request->pertanyaan,
            'status'     => 'menunggu'
        ]);

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {

    Notifikasi::create([
        'user_id' => $admin->id,
        'judul' => 'Chat Baru',
        'pesan' => 'Mahasiswa mengirim pesan baru',
        'tipe' => 'chat',
        'is_read' => false
    ]);

    if (!empty($admin->fcm_token)) {

        FirebaseNotificationService::send(
            $admin->fcm_token,
            'Chat Baru',
            'Mahasiswa mengirim pesan baru'
        );

        }
}
    }

    return response()->json([
        'success' => true,
        'data' => $chat
    ]);
});

    Route::get('/admin/chat-admin', function () {

    return ChatAdmin::where(
        'status',
        'menunggu'
    )->latest()->get();

});

Route::put('/chat-admin/{id}/jawab', function (
    \Illuminate\Http\Request $request,
    $id
) {

    $chat = ChatAdmin::findOrFail($id);

    $chat->update([
        'jawaban' => $request->jawaban,
        'status' => 'selesai'
    ]);

    \Notifikasi::create([
            'user_id' => $chat->user_id,
            'judul' => 'Balasan Admin',
            'pesan' => 'Admin telah membalas chat Anda',
            'tipe' => 'chat',
            'is_read' => false
        ]);
        
        $user = User::find($chat->user_id);

        if ($user && !empty($user->fcm_token)) {

            FirebaseNotificationService::send(
                $user->fcm_token,
                'Balasan Admin',
                'Admin telah membalas chat Anda'
            );
        }
        
    return response()->json([
        'success' => true
    ]);
});

Route::get('/pengumuman', function () {return Pengumuman::latest()->get();});
Route::post('/pengumuman', function (\Illuminate\Http\Request $request) {

    $pengumuman = Pengumuman::create([
        'judul' => $request->judul,
        'isi' => $request->isi,
    ]);

    return response()->json([
        'success' => true,
        'data' => $pengumuman
    ]);
});

Route::put('/pengumuman/{id}', function (\Illuminate\Http\Request $request, $id) {

    $pengumuman = Pengumuman::findOrFail($id);

    $pengumuman->update([
        'judul' => $request->judul,
        'isi' => $request->isi,
    ]);

    return response()->json([
        'success' => true,
        'data' => $pengumuman
    ]);
});

Route::delete('/pengumuman/{id}', function ($id) {

    Pengumuman::findOrFail($id)->delete();

    return response()->json([
        'success' => true
    ]);
});

Route::get('/chat-admin/user/{id}', function ($id) {

    return ChatAdmin::where(
        'user_id',
        $id
    )->orderBy('created_at', 'asc')
     ->get();

});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/laporan', [LaporanApiController::class, 'index']);
Route::post('/laporan', [LaporanApiController::class, 'store']);
Route::get('/laporan/semua', function () {return response()->json(Laporan::latest()->get());});
Route::put('/laporan/{id}/status', function (
    Illuminate\Http\Request $request,
    $id
) {

    try {

        $laporan = Laporan::findOrFail($id);

        $laporan->status =
            $request->status;

        $laporan->save();

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui'
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);

    }
});