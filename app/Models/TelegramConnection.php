<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramConnection extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'telegram_chat_id', 'telegram_username', 'is_active', 'linked_at'];
}
