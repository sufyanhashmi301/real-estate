<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAccount;
use App\Models\Transaction;
use App\Helpers\Account;

class GeneralLedgerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('generalLedger.index');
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
    public function general_ledger(Request $request){
        if(!empty($request->df) && !empty($request->dt) && !empty($request->LID)){
            $account=TransactionAccount::find($request->LID);
            $account=$account->Trans_Acc_Name;
            $result=Transaction::whereBetween('trans_date', [$request->df, $request->dt])->where('trans_acc_id', $request->LID)->get();
            $ob=Account::ob($request->df, $request->LID);
        }
        return view('generalLedger.print_ladger', compact('result', 'account', 'ob'));
    }
}
