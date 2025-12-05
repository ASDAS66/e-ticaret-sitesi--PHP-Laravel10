<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    // sliders tablosunu bulamazsa bu şekilde tanımlanır
    protected $table = "sliders";
}
