<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentPlan extends Model
{
    use HasFactory;
    protected $table = 'payment_plans';
    protected $fillable = [
        'plan_title',
        'booking_fee',
        'member_fee',
        'down_payment',
        'allotment_fee',
        'registry_fee',
        'annual_charges',
        'total_months',
        'plan_details',
    ];
    public static function dropdown(){
        $list='';
        $res=self::all();
        foreach ($res as $re){
            $list.='<option value="'.$re->id.'">'.$re->plan_title.'</option>';
        }
        return $list;
    }
}
