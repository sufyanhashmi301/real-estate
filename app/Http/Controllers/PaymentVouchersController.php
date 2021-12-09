<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Helpers\Account;
use DB;
use Auth;
class PaymentVouchersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('paymentVouchers.index');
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
        $rules=[
            'trans_date'=>'required',
            'payment_in'=>'required',
            'payment_from'=>'required',
            'amount'=>'required|min:1',
        ];
        $message=[
            'trans_date.required'=>'Trans Date Required',
            'payment_in.required'=>'Select Bank/Cash Account',
            'payment_from.required'=>'Select Client Account',
            'amount.required'=>'Amount Required',
        ];
        //$data=$request->except(['_token']);
        $id=$request->id;
        $this->validate($request, $rules, $message);
        $data['trans_date']=$request->trans_date;
        $data['posting_date']=$request->posting_date;
        $data['amount']=$request->amount;
        $data['vt']=2;
        $data['trans_code']=Account::trans_code();
        $data['narration']=$request->narration;
        $data['status']=0;
        $data['payment_type']=$request->payment_type;
        DB::beginTransaction();
        try{
            if($id==0){
                $data['Created_By']=Auth::user()->id;
                $data['dr_cr']=1;
                $data['trans_acc_id']=$request->payment_in;
                Transaction::create($data);
                $data['dr_cr']=2;
                $data['trans_acc_id']=$request->payment_from;
                Transaction::create($data);
            }else{
                $ret=Transaction::where('id', $id)->update($data);
            }
            DB::commit();
            return response()->json(['success'=>'Added new record Successfully.']);
        }catch (\Illuminate\Database\QueryException $e){
            $code = $e->errorInfo[1];
            return response()->json([
                'success' => 'false',
                'errors'  => $e->getMessage(),
            ], 400);
            DB::rollback();
        }
    }

    public function get_data(Request $request){
        $res=Transaction::where('vt',2)->groupBy('trans_code')->orderBy('id', 'DESC')->paginate(15);
        return $res;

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
}
