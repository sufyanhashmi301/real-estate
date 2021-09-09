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
      $plotNumbers = PlotNumber::all();
      return view('properties.plotNo.index',compact('plotNumbers'));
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
      $request->validate([
          'plot_no' =>  'required|max:191',

      ]);
      $data = $request->all();
      $plotNumber = PlotNumber::create($data);
      return redirect()->back()->with('success','successfully added');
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
    public function edit(PlotNumber $plotNumber)
    {
        //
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
    public function destroy(PlotNumber $plotNumber)
    {
        //
    }
}
