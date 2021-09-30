<?php
namespace App\Helpers;
use App\Models\Transaction;
class Account{
    //voucher types
    public static function payment_type(){
        $list='';
        $array=[1=>'Cash', 2=>'Cheque', 3=>'Online'];
        foreach ($array as $key=>$val) {
            $list.='<option value="'.$key.'">'.$val.'</option>';
        }
        return $list;
    }
    public static function trans_code(){
        $tc=Transaction::max('trans_code');
        if($tc>0){
            return $tc+1;
        }else {
            return 1;
        }
    }
}