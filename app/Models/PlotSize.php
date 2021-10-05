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

    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re) {
            $list.='<option value="'.$re->id.'">'.$re->name.'</option>';
        }
        return $list;
    }
}
