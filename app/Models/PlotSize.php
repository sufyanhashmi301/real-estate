<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlotSize extends Model
{
    use HasFactory;
    protected $table = 'plot_sizes';
    protected $fillable = [
        'name',
    ];
}
