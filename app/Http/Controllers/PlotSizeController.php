<?php

namespace App\Http\Controllers;

use App\Models\PlotSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlotSizeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $plotSizes = PlotSize::all();
       return view('properties.plotSize.index');
    }
    
    public function fetchPlotSize()
    {
        $plotSizes = PlotSize::all();
        return response()->json([
            'plotSizes'=>$plotSizes,
        ]);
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
        $validator = Validator::make($request->all(), [
            'name'=> 'required|max:191',
        ]);

        if($validator->fails())
        {
            return response()->json([
                'status'=>400,
                'errors'=>$validator->messages()
            ]);
        }
        else
        {
            $plotSize = new PlotSize;
            $plotSize->name = $request->input('name');
            $plotSize->save();
            return response()->json([
                'status'=>200,
                'message'=>'Plot Size Added Successfully.'
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PlotSize  $plotSize
     * @return \Illuminate\Http\Response
     */
    public function show(PlotSize $plotSize)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PlotSize  $plotSize
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $plotSize = PlotSize::find($id);
        if($plotSize)
        {
            return response()->json([
                'status'=>200,
                'plotSize'=> $plotSize,
            ]);
        }
        else
        {
            return response()->json([
                'status'=>404,
                'message'=>'No Plot Size Found.'
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PlotSize  $plotSize
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'=> 'required|max:191',
        ]);

        if($validator->fails())
        {
            return response()->json([
                'status'=>400,
                'errors'=>$validator->messages()
            ]);
        }
        else
        {
            $plotSize = PlotSize::find($id);
            if($plotSize)
            {
                $plotSize->name = $request->input('name');
                $plotSize->update();
                return response()->json([
                    'status'=>200,
                    'message'=>'Plot Size Updated Successfully.'
                ]);
            }
            else
            {
                return response()->json([
                    'status'=>404,
                    'message'=>'No Plot Size Found.'
                ]);
            }

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PlotSize  $plotSize
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $plotSize = PlotSize::find($id);
        if($plotSize)
        {
            $plotSize->delete();
            return response()->json([
                'status'=>200,
                'message'=>'Plot Size Deleted Successfully.'
            ]);
        }
        else
        {
            return response()->json([
                'status'=>404,
                'message'=>'No Plot Size Found.'
            ]);
        }
    }
}
