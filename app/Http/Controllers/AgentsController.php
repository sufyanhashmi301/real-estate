<?php

namespace App\Http\Controllers;

use App\Models\TransactionAccount;
use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Auth;
use Hash;
use App\helpers;
use DB;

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
        //create transaction account
        $tdata['Trans_Acc_Name']=$request->full_name;
        $tData['PID']=$request->PID;
        DB::beginTransaction();
        try {
            if ($id == '' || $id == 0) {
                $input['password'] = Hash::make($request->password);
                $user = User::create($input);
                $data['UID'] = $user->id;
                $ret = Agent::create($data);
                $tData['Parent_Type']=$ret->id;
                TransactionAccount::create($tData);
                $user->assignRole('Agent');
            } else {
                $ret = Agent::where('id', $id)->update($data);
            }
            DB::commit();
            return response()->json(['success' => 'Added new record Successfully.']);
        }catch (\Illuminate\Database\QueryException $e){
            $code = $e->errorInfo[1];
            return response()->json([
                'success' => 'false',
                'errors'  => $e->getMessage(),
            ], 400);
            DB::rollBack();
        }
    }

    public function get_data(){
        return Agent::orderBy('id','DESC')->paginate(15);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view('agents.show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return Agent::find($id);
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
        return Agent::destroy($id);
    }
}
