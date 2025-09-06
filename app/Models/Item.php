<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','title','description','category','location','date','status',
        'image','resolution','closed_at',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function reports()  { return $this->hasMany(Report::class); }
    public function comments() { return $this->hasMany(Comment::class)->latest(); }

    // Accessors
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) return null;
        if (str_starts_with($this->image, 'items/')) {
            return asset('storage/'.$this->image); // storage/app/public/items/...
        }
        return asset('images/'.$this->image);      // legacy public/images/...
    }

    public function getIsClosedAttribute(): bool
    {
        return !is_null($this->resolution);
    }
}
