<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
    protected $table = 'properties';
    protected $fillable = [
        'project_id',
        'property_name',
        'property_type_id',
        'property_block_id',
        'plot_size_id',
        'qty',
        'property_price',
        'property_desc',
    ];

    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re) {
            $list.='<option value="'.$re->id.'">'.$re->property_name.'</option>';
        }
        return $list;
    }
}
