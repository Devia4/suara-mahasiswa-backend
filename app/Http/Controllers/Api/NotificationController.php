<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notifikasi;

class NotificationController extends Controller
{
        
    public function getNotifikasi($userId)
    {
        return response()->json([
            'success' => true,
            'data' => Notifikasi::where(
                'user_id',
                $userId
            )->latest()->get()
        ]);
    }

    public function unreadCount($userId)
    {
        return response()->json([
            'success' => true,
            'count' => Notifikasi::where(
                'user_id',
                $userId
            )
            ->where('is_read', false)
            ->count()
        ]);
    }

public function readNotifikasi($id)
{
    Notifikasi::findOrFail($id)
        ->update([
            'is_read' => true
        ]);

    return response()->json([
        'success' => true
    ]);
}
    public function saveToken(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'token' => 'required'
        ]);

        User::where(
            'id',
            $request->user_id
        )->update([
            'fcm_token' => $request->token
        ]);

        return response()->json([
            'success' => true
        ]);
    }
}