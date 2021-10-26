<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Property;
use App\Models\PaymentPlan;
use App\Models\OnInstallment;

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
        if($id=='' || $id==0){
            $ret=OnInstallment::create($data);
        }else{
            $ret=OnInstallment::where('id', $id)->update($data);
        }
        if($ret){
            return response()->json(['success'=>'Added new record Successfully.']);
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
        return view('onInstallment.details');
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
