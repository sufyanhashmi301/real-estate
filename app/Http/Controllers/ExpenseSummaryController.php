<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAccount;
use App\Models\Transaction;
use App\Helpers\Account;
use App\Models\RootAccount;
use App\Models\HeadAccount;
use App\Models\SubHeadAccount;

class ExpenseSummaryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('expenseSummary.index');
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
    public function expense_summary(Request $request){
        $result=SubHeadAccount::whereIn('HID', [9,10])->get();
        $html='';
        $st=0;
        foreach ($result as $item){
            $html.='
            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
			<th colspan="3" align="left" style="padding:10px; font-size:12px;">'.$item->name.' </th>
		</tr>';
            $trans=TransactionAccount::where('PID', $item->id)->get();
            foreach ($trans as $tran){
                $st+=Account::ob(date('2021-10-13'), $tran->id);
                $html.='
                            <tr style="border-bottom:1px solid; border-bottom-style: dotted;">
								<td colspan="2" style="font-size:12px;text-align:left;padding:5px 0px 5px 60px;">'.$tran->Trans_Acc_Name.'</td>			
								<td style="font-size:12px;text-align:center;"> '.Account::show_bal(Account::ob(date('2021-10-13'), $tran->id)).'</td>		
							</tr>';
            }//trans
            $html.='
                <tr>
                <td colspan="2"  align="right" style="padding-left:100px; font-size:12px;">Total '.$item->name.'</td>
                <td style="font-size:12px;">'.Account::show_bal($st).'</td>
            </tr>';

        }//subhead;
        $html.='
            <tr>
			<td colspan="2" style="font-size: 14px; text-align:right;"></td>
			<td style="border-top: double;border-bottom: double; padding: 5px;font-size: 12px;text-align: center;"><strong>'.Account::show_bal($st).'</strong></td>
		</tr>
        ';
        return view('expenseSummary.print_expenses_summary', ['html'=>$html]);
    }
}
