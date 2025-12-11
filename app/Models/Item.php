<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'category',
        'location',
        'date_lost_found',
        'contact_name',
        'contact_email',
        'contact_phone',
        'image',
        'status',
        'user_id'
    ];
public function user(){
    return $this->belongsTo(User::class);
}
    protected $casts = [
        'date_lost_found' => 'date',
    ];
}