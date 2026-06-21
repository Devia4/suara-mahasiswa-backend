<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatAdmin;
use App\Models\Chatbot;
use Illuminate\Support\Facades\Auth;
use App\Models\Notifikasi;
use App\Models\User;

class ChatController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN MAHASISWA
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $chat = ChatAdmin::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->reverse();

        return view('chat.index', compact('chat'));
    }

    /*
    |--------------------------------------------------------------------------
    | KIRIM CHAT MAHASISWA
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $pesan = strtolower($request->pesan);

        $bot =
        'Maaf, pesan tidak dikenali 😅
        <br>
        Pesan anda telah dialihkan ke admin kampus.';

        /*
        |--------------------------------------------------------------------------
        | BOT OTOMATIS
        |--------------------------------------------------------------------------
        */

       $faq = Chatbot::all();

        $jawabanBot = null;

        foreach($faq as $item){

            if(str_contains($pesan, strtolower($item->keyword))){

                $jawabanBot = $item->jawaban;
                break;
            }
        }

        if($jawabanBot){

    ChatAdmin::create([
        'user_id' => Auth::id(),
        'pertanyaan' => $request->pesan,
        'jawaban' => $jawabanBot,
        'status' => 'selesai'
    ]);

}else{

    ChatAdmin::create([
        'user_id' => Auth::id(),
        'pertanyaan' => $request->pesan,
        'status' => 'menunggu'
    ]);
    $admins = User::where('role', 'admin')->get();

foreach ($admins as $admin) {

    Notifikasi::create([
        'user_id' => $admin->id,
        'judul' => 'Chat Baru',
        'pesan' => Auth::user()->name . ' mengirim pesan',
        'tipe' => 'chat'
    ]);
}
}
        /*
        |--------------------------------------------------------------------------
        | SIMPAN CHAT
        |--------------------------------------------------------------------------
        */

        


        return back();
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN ADMIN CHAT
    |--------------------------------------------------------------------------
    */

    public function admin()
{
    $chat = ChatAdmin::where(
        'status',
        'menunggu'
    )->latest()->get();

    return view(
        'admin.chat',
        compact('chat')
    );
}

    /*
    |--------------------------------------------------------------------------
    | BALAS ADMIN
    |--------------------------------------------------------------------------
    */

    public function balas(Request $request, $id)
{
    $chat = ChatAdmin::findOrFail($id);

    $chat->jawaban =
        $request->balasan_admin;

    $chat->status =
        'selesai';

    $chat->save();

    Notifikasi::create([
    'user_id' => $chat->user_id,
    'judul' => 'Balasan Admin',
    'pesan' => 'Admin membalas pesan anda',
    'tipe' => 'chat'
]);

    return back()->with(
        'success',
        'Jawaban berhasil dikirim'
    );
}
}