<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionAccount extends Model
{
    use HasFactory;
    protected $fillable=['Trans_Acc_Name', 'PID', 'Parent_Type', 'OB', 'OB_Type', 'BID', 'Created_BY', 'Updated_By', 'Last_Activity'];

    public function subhead(){
        return $this->belongsTo(SubHeadAccount::class,'PID', 'id');
    }
    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re){
            $list.='<option value="'.$re->id.'">'.$re->Trans_Acc_Name.'</option>';
        }
        return $list;
    }
}
