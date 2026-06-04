<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpcrForm extends Model
{
    use HasFactory;
    
    protected $guarded = []; // Allows all columns to be saved

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}