<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAccount;
use App\Models\Transaction;
use App\Helpers\Account;
use App\Models\RootAccount;
use App\Models\HeadAccount;
use App\Models\SubHeadAccount;
class TrialBalanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('trialBalance.index');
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
    public function trial_balance(Request $request){
        $ra_result=RootAccount::all();
        $html='';
        foreach ($ra_result as $item){
            $html.='
            <tr>
				<th colspan="2" align="left" style="padding-left:10px; font-size:12px">0'.$item->id.' '.$item->name.'</th>
			</tr>';
            $h_res=HeadAccount::where('RID', $item->id)->get();
            foreach ($h_res as $h_re) {
                $html.='
                <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
					<th colspan="2" align="left" style="padding-left:20px; font-size:12px">00'.$h_re->id.' '.$h_re->name.'</th>
				</tr>';
                $sh_res=SubHeadAccount::where('HID', $h_re->id)->get();
                $th=0;
                foreach ($sh_res as $sh_re){
                    $html.='<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
                                <th colspan="2" align="left" style="padding:10px; font-size:12px; color:#7d7fc4;">000'.$sh_re->id.'. '.$sh_re->name.'</th>
                            </tr>';
                    $trans=TransactionAccount::where('PID', $sh_re->id)->get();
                    $tt=0;
                    foreach ($trans as $tran){
                        $tt+=Account::ob(date('2021-10-10'), $tran->id);
                        $html.='
                            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">'.$tran->Trans_Acc_Name.'</td>
								<td style="font-size:12px;text-align:right;">'.Account::show_bal(Account::ob(date('2021-10-10'), $tran->id)).'</td>
							</tr>
                        ';
                    }
                    $html.='<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
                        <th style="font-size:12px; text-align:right; padding:5px;">Total  '.$sh_re->name.'</th>
                        <th style="font-size:12px;text-align:right;">'.Account::show_bal($tt).'</th>
                    </tr>';
                    $th+=$tt;
                }

                $html.='
                        <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
                                    <th style="font-size:12px; text-align:right">Total  '.$h_re->name.'</th>
                                    <th style="font-size:12px;text-align:right;">'.Account::show_bal($th).'</th>
                                </tr>';
            }
            $html.=
                '<tr style="border-bottom:1px solid; border-bottom-style: dotted;">
                    <th style="font-size:12px; text-align:right;color:#7d7fc4; padding:5px;">Total  '.$item->name.'</th>
                    <th style="font-size:12px;text-align:right;">(3,691,506.47)&nbsp; Cr</th>
                </tr>';
        }
        return view('trialBalance.print_trial_balance', ['html'=>$html]);
    }
}
