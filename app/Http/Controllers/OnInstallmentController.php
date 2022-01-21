<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Property;
use App\Models\PaymentPlan;
use App\Models\OnInstallment;
use App\Models\CustomerInstallment;
use App\Models\TransactionAccount;
use DB;
use Auth;
use App\Helpers\Account;
use App\Models\Transaction;

class OnInstallmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('onInstallment.index');
    }

    public function getCustomer($id){

        return Customer::find($id);

    }

    public function getProperty($id){

        return Property::find($id);

    }

    public function getInstallmentPlan($id){

        return PaymentPlan::find($id);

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
            'installment_plan_id' => 'required',
            'booking_fee' => 'required',
            'member_fee' => 'required',
            'down_payment' => 'required',
            'allotment_fee' => 'required',
            'registry_fee' => 'required',
            'annual_charges' => 'required',
            'total_installments' => 'required',
            'monthly_installment' => 'required',
        ];
        $message=[
            'customer_id.required' => 'Select Customer Required',
            'property_id.required' => 'Select Property Required',
            'fileno_id.required' => 'Select File No Required',
            'plotno_id.required' => 'Select Plot No Required',
            'installment_plan_id.required' => 'Select Installment Plan Required',
            'booking_fee.required' => 'Booking Fee Required',
            'member_fee.required' => 'Member Fee Required',
            'down_payment.required' => 'Down Payment Required',
            'allotment_fee.required' => 'Allotment Fee Required',
            'registry_fee.required' => 'Registry Fee Required',
            'annual_charges.required' => 'Annual Charges Required',
            'total_installments.required' => 'Total Installments Required',
            'monthly_installment.required' => 'Monthly Installment Required',

        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token']);
        $id=$request->id;
        $customer_id = $request->customer_id;
        $property_id = $request->property_id;
        $monthly_installment = $request->monthly_installment;
        $total_installments = $request->total_installments;
        $tdata['trans_date']=date('Y-m-d');
        $tdata['amount']=$request->property_price;
        $tdata['vt']=1;
        $tdata['narration']='Property Purchased on Installment';
        $tdata['status']=1;
        DB::beginTransaction();
        try {
            if ($id == '' || $id == 0) {
                $ret = OnInstallment::create($data);
                for ($i = 0; $i < $total_installments; $i++) {
                    $next_month = strtotime("+".$i." month");
                    $due_date = date('Y-m-d', $next_month);
                    $installment = CustomerInstallment::create([
                        'customer_id' => $customer_id,
                        'property_id' => $property_id,
                        'monthly_installment' => $monthly_installment,
                        'due_date' => $due_date,
                        'status' => 0,
                        'OI_ID'=>$ret->id,
                    ]);
                }
                //accounts entry
                $custID=TransactionAccount::where(['Parent_Type'=>$request->customer_id, 'PID'=>2])->value('id');
                $agentID=TransactionAccount::where(['Parent_Type'=>$request->agent_id, 'PID'=>12])->value('id');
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
                $ret = OnInstallment::where('id', $id)->update($data);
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
        return OnInstallment::with(['customer', 'property', 'fileNumber', 'plotNumber', 'plan', 'agent'])->paginate(15);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $result=OnInstallment::with(['property','customer'])->find($id);
        $installment=CustomerInstallment::where('OI_ID', $id)->get();
        return view('onInstallment.details', compact('result','installment'));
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
    public function installment_view($id){
        return CustomerInstallment::find($id);
    }
    public function installment_paid(Request $request){
        $rules = [
            'due_date' => 'required',
            'due_payment' => 'required',
        ];
        $message=[
            'due_date.required' => 'Due Date Required',
            'due_payment.required' => 'Due Payment Required',

        ];
        $this->validate($request, $rules, $message);
        $id=$request->id;
        $tdata['trans_date']=date('Y-m-d');
        $tdata['amount']=$request->due_payment;
        $tdata['vt']=1;
        $tdata['narration']='Paid Installment for the month of '.$request->due_date.'';
        $tdata['status']=1;
        DB::beginTransaction();
        try {
            if ($id != '' || $id != 0) {
                $ret = CustomerInstallment::where('id', $id)->update(['status'=>1]);
                //accounts entry
                $custID=TransactionAccount::where(['Parent_Type'=>$request->customer_id, 'PID'=>2])->value('id');
                $tdata['Created_By']=Auth::user()->id;
                $tdata['trans_code']=Account::trans_code();
                $tdata['dr_cr']=2;
                $tdata['trans_acc_id']=$custID;
                Transaction::create($tdata);
                //commission
                $tdata['dr_cr']=1;
                $tdata['amount']=$request->due_payment;
                $tdata['trans_acc_id']=1;
                Transaction::create($tdata);
            }
            DB::commit();
            return response()->json(['success' => 'Added new record Successfully.']);
        }catch (\Illuminate\Database\QueryException $e){
            $code = $e->errorInfo[1];
            return response()->json([
                'success' => 'false',
                'code'  => $e->errorInfo,
            ], 400);
            DB::rollback();
        }
    }
}
