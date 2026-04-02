<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $fillable = [
        'pro_name',
        'description',
        'status',
        'user_id',
    ];
    public function products(){
        return $this->belongsTo(User::class);
    }

}
