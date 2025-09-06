<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['item_id','last_message_at'];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function item()        { return $this->belongsTo(Item::class); }
    public function messages()    { return $this->hasMany(Message::class)->orderBy('created_at'); }
    public function participants()
    {
        return $this->belongsToMany(User::class, 'conversation_user')
                    ->withPivot('last_read_at')
                    ->withTimestamps();
    }
}
