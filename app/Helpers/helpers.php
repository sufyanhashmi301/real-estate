<?php
namespace App\Helpers;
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
}