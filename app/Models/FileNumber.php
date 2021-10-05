<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileNumber extends Model
{
    use HasFactory;
    protected $fillable = [
        'file_no',
    ];
    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re){
            $list.='<option value="'.$re->id.'">'.$re->file_no.'</option>';
        }
        return $list;
    }
}
