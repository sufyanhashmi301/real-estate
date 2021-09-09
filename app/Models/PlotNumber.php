<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlotNumber extends Model
{
    use HasFactory;
    protected $fillable = [
        'plot_no',
    ];
}
