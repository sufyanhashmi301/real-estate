<?php
namespace App\Helpers;
use App\Models\Transaction;
use App\Models\TransactionAccount;
use DB;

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
    //@trnas code format tcf=trans_code_format
    public static function tcf($number){
        if($number<10){
            return '0'.$number;
        }else{
            return $number;
        }
    }
    //@voucher type rv=receipt voucehr pv=payment voucher jv=journal voucher
    public static function vt($type){
        if($type==1){
            return 'RV';
        }elseif ($type==2){
            return 'PV';
        }else{
            return 'PV';
        }
    }
    //@opening balance as on date as well while createing account
    public static function ob($date, $tid){
        $df=date('Y-m-d', strtotime('0 day', strtotime('2015-08-10')));
        $dt=date('Y-m-d', strtotime('-1 day', strtotime($date)));
        $ob_res=TransactionAccount::find($tid);
        if($ob_res->OB_Type=='1'){
            $opening_balance=$ob_res->ob;
        }else{
            $opening_balance=-$ob_res->ob;
        }
        $dr=Transaction::whereBetween('trans_date', [$df, $dt])->where(['trans_acc_id'=>$tid, 'dr_cr'=>1])->sum('amount');
        $cr=Transaction::whereBetween('trans_date', [$df, $dt])->where(['trans_acc_id'=>$tid, 'dr_cr'=>2])->sum('amount');
        $ob=$opening_balance+($dr-$cr);
        if($ob>0){
            return $ob;
        }else{
            return $ob;
        }
    }
    //@dr or cr
    public static function show_bal($bal){
        if ($bal>0) {
            return number_format(abs($bal), 2)." Dr";
        }
        elseif($bal<0) {
            return '('.number_format(abs($bal), 2).") Cr";
        }
        elseif($bal==0) {
            return "Nil";
        }
    }
    //@show balance
    public static function abs_bal($bal)
    {
            return  number_format(abs($bal), 2);
    }
}