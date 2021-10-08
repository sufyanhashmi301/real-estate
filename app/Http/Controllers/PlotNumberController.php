<?php

namespace App\Http\Controllers;

use App\Models\PlotNumber;
use Illuminate\Http\Request;

class PlotNumberController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      return view('properties.plotNo.index');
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
            'plot_no' => 'required',
        ];
        $message=[
            'plot_no.required'=>'Plot Number Required',
        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token']);
        $id=$request->id;
        if($id=='' || $id==0){
            $ret=PlotNumber::create($data);
        }else{
            $ret=PlotNumber::where('id', $id)->update($data);
        }
        if($ret){
            return response()->json(['success'=>'Added new record Successfully.']);
        }

    }

    public function get_data(){
        return PlotNumber::paginate(15);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PlotNumber  $plotNumber
     * @return \Illuminate\Http\Response
     */
    public function show(PlotNumber $plotNumber)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PlotNumber  $plotNumber
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return PlotNumber::find($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PlotNumber  $plotNumber
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PlotNumber $plotNumber)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PlotNumber  $plotNumber
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         return PlotNumber::destroy($id);
    }
}
