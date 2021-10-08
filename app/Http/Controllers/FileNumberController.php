<?php

namespace App\Http\Controllers;

use App\Models\FileNumber;
use Illuminate\Http\Request;

class FileNumberController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){

      return view('properties.fileNo.index');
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
            'file_no' => 'required',
        ];
        $message=[
            'file_no.required'=>'File Number Required',
        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token']);
        $id=$request->id;
        if($id=='' || $id==0){
            $ret=FileNumber::create($data);
        }else{
            $ret=FileNumber::where('id', $id)->update($data);
        }
        if($ret){
            return response()->json(['success'=>'Added new record Successfully.']);
        }

    }

    public function get_data(){
        return FileNumber::paginate(15);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FileNumber  $fileNumber
     * @return \Illuminate\Http\Response
     */
    public function show(FileNumber $fileNumber)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FileNumber  $fileNumber
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return FileNumber::find($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FileNumber  $fileNumber
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FileNumber $fileNumber)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FileNumber  $fileNumber
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return FileNumber::destroy($id);
    }
}
