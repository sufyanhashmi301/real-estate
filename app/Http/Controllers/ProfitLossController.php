<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAccount;
use App\Models\Transaction;
use App\Helpers\Account;
use App\Models\SubHeadAccount;

class ProfitLossController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('profitLoss.index');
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
    //@get profit & loss of account
    public function profit_loss(Request $request){
        $result=SubHeadAccount::whereIn('HID', [9,10,11])->get();
        $html='';
        $st=0;
        foreach ($result as $item){
            $html.='
            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<th colspan="2" align="left" style="padding:10px; font-size:12px;">'.$item->name.' </th>
		</tr>';
            $trans=TransactionAccount::where('PID', $item->id)->get();
            foreach ($trans as $tran){
                $st+=Account::ob(date('2021-10-13'), $tran->id);
                $html.='
                            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">'.$tran->Trans_Acc_Name.'</td>			
								<td style="font-size:12px;text-align:center;"> '.Account::show_bal(Account::ob(date('2021-10-13'), $tran->id)).'</td>		
							</tr>';
            }//trans
            $html.='
                <tr>
                <td align="right" style="padding-left:100px; font-size:12px;">Total '.$item->name.'</td>
                <td style="font-size:12px;">'.Account::show_bal($st).'</td>
            </tr>';

        }//subhead;
        //income site
        $Inresult=SubHeadAccount::whereIn('HID', [7])->get();
        $st=0;
        foreach ($Inresult as $Inres){
            $html.='
            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<th colspan="2" align="left" style="padding:10px; font-size:12px;">'.$Inres->name.' </th>
		</tr>';
            $trans=TransactionAccount::where('PID', $Inres->id)->get();
            foreach ($trans as $tran){
                $st+=Account::ob(date('2021-10-13'), $tran->id);
                $html.='
                            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">'.$tran->Trans_Acc_Name.'</td>			
								<td style="font-size:12px;text-align:center;"> '.Account::show_bal(Account::ob(date('2021-10-13'), $tran->id)).'</td>		
							</tr>';
            }//trans
            $html.='
                <tr>
                <td align="right" style="padding-left:100px; font-size:12px;">Total '.$Inres->name.'</td>
                <td style="font-size:12px;">'.Account::show_bal($st).'</td>
            </tr>';

        }//subhead;
        $html.='
            <tr>
			<td style="font-size: 14px; text-align:right;"></td>
			<td style="border-top: double;border-bottom: double; padding: 5px;font-size: 12px;text-align: center;"><strong>'.Account::show_bal($st).'</strong></td>
		</tr>
        ';
        return view('profitLoss.print_profit_loss', ['html'=>$html]);
    }
}
