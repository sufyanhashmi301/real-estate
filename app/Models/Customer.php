<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $table = 'customers';
    protected $fillable = [
        'customer_name',
        'father_name',
        'customer_nic',
        'home_phone_no',
        'office_phone_no',
        'cell_no',
        'residential_address',
        'postal_address',
        'nextOfKin_name',
        'nextOfKin_relation',
        'nextOfKin_nic',
        'nextOfKin_home_phone_no',
        'nextOfKin_office_phone_no',
        'nextOfKin_cell_no',
        'nextOfKin_permanent_address',
    ];

    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re){
            $list.='<option value="'.$re->id.'">'.$re->customer_name.'</option>';
        }
        return $list;
    }
}
