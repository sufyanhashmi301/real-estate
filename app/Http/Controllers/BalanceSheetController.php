<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAccount;
use App\Models\Transaction;
use App\Helpers\Account;
use App\Models\RootAccount;
use App\Models\HeadAccount;
use App\Models\SubHeadAccount;

class BalanceSheetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('balanceSheet.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    //@get generl ledger any type of account
    public function balance_sheet(Request $request){
        $ra_result=RootAccount::where('id',1)->get();
        $html='';
        $At=0;
        foreach ($ra_result as $item){
            $html.='
            <tr>
				<th colspan="3" align="left" style="padding-left:10px; font-size:12px">0'.$item->id.' '.$item->name.'</th>
			</tr>';
            $h_res=HeadAccount::where('RID', $item->id)->get();
            foreach ($h_res as $h_re) {
                $html.='
                <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
					<th colspan="3" align="left" style="padding-left:20px; font-size:12px">00'.$h_re->id.'. '.$h_re->name.'</th>
				</tr>';
                $sh_res=SubHeadAccount::where('HID', $h_re->id)->get();
                $th=0;
                foreach ($sh_res as $sh_re){
                    $html.='<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
                                <th colspan="3" align="left" style="padding:10px; font-size:12px; color:#7d7fc4;">000'.$sh_re->id.'. '.$sh_re->name.'</th>
                            </tr>';
                    $trans=TransactionAccount::where('PID', $sh_re->id)->get();
                    foreach ($trans as $tran){
                        $At+=Account::ob(date('2021-10-15'), $tran->id);
                        $html.='
                            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td colspan="" style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">'.$tran->Trans_Acc_Name.'</td>			
								<td style="font-size:12px;text-align:right;"> '.Account::show_bal(Account::ob(date('2021-10-15'), $tran->id)).'</td>		
							</tr>';
                    }//trans
                }//subhead
            }//head
            $html.='
                    <tr style="border-bottom: 3px double #000;">
                    <th colspan="" style="text-align:right;color:#7d7fc4">Total  Assets:</th>
                    <th style="text-align:right;">'.Account::show_bal($At).'</th>
                </tr>';
        }//root
        //liability and equity
        $lt=0;
        $la_result=RootAccount::whereIn('id',[2])->get();
        foreach ($la_result as $la_res){
            $html.='
            <tr>
				<th colspan="3" align="left" style="padding-left:10px; font-size:12px">0'.$la_res->id.' '.$la_res->name.'</th>
			</tr>';
            $lh_res=HeadAccount::where('RID', $la_res->id)->get();
            foreach ($lh_res as $lh_re) {
                $html.='
                <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
					<th colspan="3" align="left" style="padding-left:20px; font-size:12px">00'.$lh_re->id.'. '.$lh_re->name.'</th>
				</tr>';
                $sh_res=SubHeadAccount::where('HID', $lh_re->id)->get();
                foreach ($sh_res as $sh_re){
                    $html.='<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
                                <th colspan="3" align="left" style="padding:10px; font-size:12px; color:#7d7fc4;">000'.$sh_re->id.'. '.$sh_re->name.'</th>
                            </tr>';
                    $trans=TransactionAccount::where('PID', $sh_re->id)->get();
                    foreach ($trans as $tran){
                        $lt+=Account::ob(date('2021-10-15'), $tran->id);
                        $html.='
                            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td colspan="" style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">'.$tran->Trans_Acc_Name.'</td>			
								<td style="font-size:12px;text-align:right;"> '.Account::show_bal(Account::ob(date('2021-10-15'), $tran->id)).'</td>		
							</tr>';
                    }//trans
                }//subhead
            }//head
            $html.='
            <tr style="border-bottom: 3px double #000;">
                <th colspan="" style="text-align:right;color:#7d7fc4">Total  '.$la_res->name.':</th>
                <th style="text-align:right;">'.Account::show_bal($lt).'</th>
		    </tr>';
        }//root
        //equity
        $et=0;
        $la_result=RootAccount::whereIn('id',[3])->get();
        foreach ($la_result as $la_res){
            $html.='
            <tr>
				<th colspan="3" align="left" style="padding-left:10px; font-size:12px">0'.$la_res->id.' '.$la_res->name.'</th>
			</tr>';
            $lh_res=HeadAccount::where('RID', $la_res->id)->get();
            foreach ($lh_res as $lh_re) {
                $html.='
                <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
					<th colspan="3" align="left" style="padding-left:20px; font-size:12px">00'.$lh_re->id.'. '.$lh_re->name.'</th>
				</tr>';
                $sh_res=SubHeadAccount::where('HID', $lh_re->id)->get();
                foreach ($sh_res as $sh_re){
                    $html.='<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
                                <th colspan="3" align="left" style="padding:10px; font-size:12px; color:#7d7fc4;">000'.$sh_re->id.'. '.$sh_re->name.'</th>
                            </tr>';
                    $trans=TransactionAccount::where('PID', $sh_re->id)->get();
                    foreach ($trans as $tran){
                        $et+=Account::ob(date('2021-10-15'), $tran->id);
                        $html.='
                            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td colspan="" style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">'.$tran->Trans_Acc_Name.'</td>			
								<td style="font-size:12px;text-align:right;"> '.Account::show_bal(Account::ob(date('2021-10-15'), $tran->id)).'</td>		
							</tr>';
                    }//trans
                }//subhead
            }//head
            $html.='
            <tr style="border-bottom: 3px double #000;">
                <th colspan="" style="text-align:right;color:#7d7fc4">Total  '.$la_res->name.':</th>
                <th style="text-align:right;">'.Account::show_bal($et).'</th>
		    </tr>';
        }//root
        $html.='
            <tr>
			<th style="padding: 2px; text-align:right;">Difference</th>
			<th style="padding: 2px;text-align: right;">'.Account::show_bal($At-$lt-$et).'</th>
		</tr>
        ';
        return view('balanceSheet.print_balance_sheet', ['html'=>$html]);
    }
}
