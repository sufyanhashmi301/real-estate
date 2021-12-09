<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mockery\Exception;
use App\Models\SubHeadAccount;
use DB;

class SubHeadAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       return view('subHeadAccount.index');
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
        $rules=[
            'name'=>'required',
            'HID'=>'required',
            'RID'=>'required',
        ];
        $message=[
            'name.required'=>'Name Required',
            'HID.required'=>'Head Account Required',
            'RID.required'=>'Root Account Required',
        ];
        $data=$request->except(['_token']);
        $id=$request->id;
        $this->validate($request, $rules, $message);
        try{
            if($id==0){
                $ret=SubHeadAccount::create($data);
            }else{
                $ret=SubHeadAccount::where('id', $id)->update($data);
            }
            if($ret){
                return response()->json(['success'=>'Added new record Successfully.']);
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
        $result=DB::table('sub_head_accounts')
            ->join('head_accounts', 'sub_head_accounts.HID', '=', 'head_accounts.id')
            ->join('root_accounts', 'head_accounts.RID', '=', 'root_accounts.id')
            ->select('head_accounts.name AS headName', 'sub_head_accounts.*',
                'root_accounts.name AS rootName')
            ->orderBy('sub_head_accounts.id', 'DESC')
            ->paginate(1000);
        return $result;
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
        return SubHeadAccount::find($id);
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
