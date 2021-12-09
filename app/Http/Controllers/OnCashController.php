<?php

namespace App\Http\Controllers;

use App\Models\TransactionAccount;
use Illuminate\Http\Request;
use App\Models\OnCash;
use App\Models\Customer;
use App\Models\Property;
use App\Helpers\Account;
use Auth;
use DB;
use App\Models\Transaction;

class OnCashController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('onCash.index');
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
        $rules = [
            'customer_id' => 'required',
            'property_id' => 'required',
            'fileno_id' => 'required',
            'plotno_id' => 'required',
        ];
        $message=[
            'customer_id.required' => 'Select Customer Required',
            'property_id.required' => 'Select Property Required',
            'fileno_id.required' => 'Select File No Required',
            'plotno_id.required' => 'Select Plot No Required',

        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token']);
        $id=$request->id;
        $tdata['trans_date']=date('Y-m-d');
        $tdata['amount']=$request->property_price;
        $tdata['vt']=1;
        $tdata['trans_code']=Account::trans_code();
        $tdata['narration']='Property Purchased on Cash';
        $tdata['status']=1;
        DB::beginTransaction();
        try {
            if ($id == '' || $id == 0) {
                $ret = OnCash::create($data);
                $custID=TransactionAccount::where(['Parent_Type'=>$request->customer_id, 'PID'=>2])->value('id');
                $agentID=TransactionAccount::where(['Parent_Type'=>$request->agent_id, 'PID'=>12])->value('id');
                //create transaction entry
                $tdata['Created_By']=Auth::user()->id;
                $tdata['trans_code']=Account::trans_code();
                $tdata['dr_cr']=1;
                $tdata['trans_acc_id']=$custID;
                Transaction::create($tdata);
                //commission
                $tdata['dr_cr']=2;
                $tdata['amount']=($request->property_price)/($request->agent_commission)*100;
                $tdata['trans_acc_id']=$agentID;
                Transaction::create($tdata);
            } else {
                $ret = OnCash::where('id', $id)->update($data);
            }
            DB::commit();
            if ($ret) {
                return response()->json(['success' => 'Added new record Successfully.']);
            }

        }catch (\Illuminate\Database\QueryException $e){
            $code = $e->errorInfo[1];
            return response()->json([
                'success' => 'false',
                'code'  => $e->errorInfo,
            ], 400);
            DB::rollback();
        }

    }

    public function get_data(){
        return OnCash::with(['customer', 'property', 'fileNumber', 'plotNumber', 'agent'])->paginate(15);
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
        return OnCash::find($id);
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
        return OnCash::destroy($id);
    }
}
