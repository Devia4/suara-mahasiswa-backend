<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatAdmin extends Model
{
    protected $table = 'chat_admin';

    protected $fillable = [
        'user_id',
        'pertanyaan',
        'jawaban',
        'status'
    ];
}