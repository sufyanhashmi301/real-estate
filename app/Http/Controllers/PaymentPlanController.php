<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentPlan;

class PaymentPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $paymentPlans = PaymentPlan::all();
        return view('properties.paymentPlan.index',compact('paymentPlans'));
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
            'plan_title' => 'required',
            'booking_fee' => 'required',
            'member_fee' => 'required',
            'down_payment' => 'required',
            'allotment_fee' => 'required',
            'registry_fee' => 'required',
            'annual_charges' => 'required',
            'total_months' => 'required',
            'plan_details' => 'required',
        ];
        $message=[
            'plan_title.required'=>'plan Title Required',
            'booking_fee.required'=>'booking fee Required',
            'member_fee.required'=>'member fee Required',
            'down_payment.required'=>'down payment Required',
            'allotment_fee.required'=>'allotment fee Required',
            'registry_fee.required'=>'registry fee Required',
            'annual_charges.required'=>'annual charges Required',
            'total_months.required'=>'total months Required',
            'plan_details.required'=>'plan details Required',
        ];
        $this->validate($request, $rules, $message);
        $data = $request->all();
        $PaymentPlan = PaymentPlan::create($data);
        return redirect()->back()->with('success','successfully added');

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
