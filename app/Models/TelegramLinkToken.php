<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramLinkToken extends Model
{
    protected $fillable = ['user_id', 'token_hash', 'expires_at', 'used_at'];
}
