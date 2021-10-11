<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OnCash;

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
            'select_customer_id' => 'required',
            'select_property_id' => 'required',
            'select_fileno_id' => 'required',
            'select_plotno_id' => 'required',
            'registry_fee' => 'required',
            'agents' => 'required',
            'target_details' => 'required',
        ];
        $message=[
            'select_customer_id.required'=>'Select Customer Required',
            'select_property_id.required'=>'Select Property Required',
            'select_fileno_id.required'=>'Select File No Required',
            'select_plotno_id.required'=>'Select Plot No Required',
            'registry_fee.required'=>'Registry Fee Required',
            'agents.required'=>'Agents Required',
            'target_details.required'=>'Details Required',
        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token']);
        $id=$request->id;
        if($id=='' || $id==0){
            $ret=OnCash::create($data);
        }else{
            $ret=OnCash::where('id', $id)->update($data);
        }
        if($ret){
            return response()->json(['success'=>'Added new record Successfully.']);
        }

    }
    
    public function get_data(){
        return OnCash::paginate(15);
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
