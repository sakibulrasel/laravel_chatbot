<?php

namespace SakibulHaque\LaravelChatbot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class ChatbotAdmin extends Model
{
    protected $table = 'chatbot_admins';

    protected $fillable = [
        'username',
        'password',
        'name',
        'email',
        'status',
        'last_login_at',
    ];

    protected $casts = [
        'status' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function setPasswordAttribute(?string $value): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $this->attributes['password'] = Hash::make($value);
    }
}
