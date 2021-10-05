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
    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re) {
            $list.='<option value="'.$re->id.'">'.$re->plot_no.'</option>';
        }
        return $list;
    }
}
