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
    public function index()
    {
      $fileNumbers = FileNumber::all();
      return view('properties.fileNo.index',compact('fileNumbers'));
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
          'file_no' =>  'required|max:191',

      ]);
      $data = $request->all();
      $fileNumber = FileNumber::create($data);
      return redirect()->back()->with('success','successfully added');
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
    public function edit(FileNumber $fileNumber)
    {
        //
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
    public function destroy(FileNumber $fileNumber)
    {
        //
    }
}
