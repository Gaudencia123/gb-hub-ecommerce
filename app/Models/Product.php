<?php

namespace App\Models; // LAZIMA iwe hivi

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // Hapa unaweza kuongeza fillable kama unataka
    protected $fillable = ['name', 'price', 'description', 'user_id'];
}
