<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;
    protected $table = 'agents';
    protected $fillable = [
        'full_name',
        'father_name',
        'nic',
        'phone_no',
        'email',
        'address',
        'UID',
    ];
    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re){
            $list.='<option value="'.$re->id.'">'.$re->full_name.'</option>';
        }
        return $list;
    }
}
