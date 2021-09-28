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
       return view('properties.plotSize.index');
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
            'name' => 'required',
        ];
        $message=[
            'name.required'=>'Plot Size Required',
        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token']);
        $id=$request->id;
        if($id=='' || $id==0){
            $ret=PlotSize::create($data);
        }else{
            $ret=PlotSize::where('id', $id)->update($data);
        }
        if($ret){
            return response()->json(['success'=>'Added new record Successfully.']);
        }

    }

    public function get_data(){
        return PlotSize::paginate(15);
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
        return PlotSize::find($id);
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
