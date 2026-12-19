<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hoodie extends Model
{
    protected $fillable = ['nama', 'ukuran', 'harga', 'stok', 'foto'];
}