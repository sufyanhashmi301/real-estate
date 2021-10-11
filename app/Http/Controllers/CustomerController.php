<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use DB;
use App\Models\TransactionAccount;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('customer.index');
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
            'customer_name' => 'required',
            'father_name' => 'required',
            'customer_nic' => 'required',
            'home_phone_no' => 'required',
            'office_phone_no' => 'required',
            'cell_no' => 'required',
            'residential_address' => 'required',
            'postal_address' => 'required',
            'nextOfKin_name' => 'required',
            'nextOfKin_relation' => 'required',
            'nextOfKin_nic' => 'required',
            'nextOfKin_home_phone_no' => 'required',
            'nextOfKin_office_phone_no' => 'required',
            'nextOfKin_cell_no' => 'required',
            'nextOfKin_permanent_address' => 'required',
            'PID' => 'required',
        ];
        $message=[
            'customer_name.required'=>'Customer Name Required',
            'father_name.required'=>'Father Name Required',
            'customer_nic.required'=>'Customer NIC Required',
            'home_phone_no.required'=>'Home Phone No Required',
            'office_phone_no.required'=>'Office Phone No Required',
            'cell_no.required'=>'Cell No Required',
            'residential_address.required'=>'Residential Address Required',
            'postal_address.required'=>'Postal Address Required',
            'nextOfKin_name.required'=>'Next Of Kin Name Required',
            'nextOfKin_relation.required'=>'Next Of Kin Relation Required',
            'nextOfKin_nic.required'=>'Next Of Kin NIC Required',
            'nextOfKin_home_phone_no.required'=>'Next Of Kin Home Phone No Required',
            'nextOfKin_office_phone_no.required'=>'Next Of Kin Office Phone No Required',
            'nextOfKin_cell_no.required'=>'Next Of Kin Cell No Required',
            'nextOfKin_permanent_address.required'=>'Next Of Kin Permanent Address Required',
            'PID.required' => 'Account Type Required',
        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token']);
        $id=$request->id;
        $tData['Trans_Acc_Name']=$request->customer_name;
        $tData['PID']=$request->PID;
        DB::beginTransaction();
        try {
            if ($id == '' || $id == 0) {
                $ret = Customer::create($data);
                $tData['Parent_Type']=$ret->id;
                TransactionAccount::create($tData);
            } else {
                $ret = Customer::where('id', $id)->update($data);
            }
            DB::commit();
            if ($ret) {
                return response()->json(['success' => 'Added new record successfully.']);
            }
        }catch (\Illuminate\Database\QueryException $e){
            $code = $e->errorInfo[1];
            return response()->json([
                'success' => 'false',
                'errors'  => $e->getMessage(),
            ], 400);
        }

    }

    public function get_data(){
        return Customer::paginate(15);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view('customer.show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return Customer::find($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Customer $customer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return Customer::destroy($id);
    }
}
