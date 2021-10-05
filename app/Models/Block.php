<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasFactory;
    protected $table = 'blocks';
    protected $fillable = [
        'block_title',
    ];
    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re){
            $list.='<option value="'.$re->id.'">'.$re->block_title.'</option>';
        }
        return $list;
    }
}
