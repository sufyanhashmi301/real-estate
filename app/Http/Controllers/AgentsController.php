<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Auth;
use Hash;
use App\helpers;

class AgentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('agents.index');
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
            'full_name' => 'required',
            'father_name' => 'required',
            'nic' => 'required',
            'phone_no' => 'required',
            'email' => 'required',
            'password' => 'required',
            'address' => 'required',
        ];
        $message=[
            'full_name.required'=>'Full Name Required',
            'father_name.required'=>'Father Name Required',
            'nic.required'=>'NIC Required',
            'phone_no.required'=>'Phone No Required',
            'email.required'=>'Email Required',
            'password.required'=>'Password Required',
            'address.required'=>'Address Required',
        ];
        $this->validate($request, $rules, $message);
        $data=request()->except(['_token', 'password']);
        $input['name'] = $request->full_name;
        $input['email'] = $request->email;
        $id=$request->id;
        if($id=='' || $id==0){
            $ret = Agent::create($data);
            $input['password'] = Hash::make($request->password);
            $user = User::create($input);
            $user->assignRole('Agent');
        }else{
            $ret=Agent::where('id', $id)->update($data);
        }
        if($ret){
            return response()->json(['success'=>'Added new record Successfully.']);
        }
    }

    public function get_data(){
        return Agent::paginate(15);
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
