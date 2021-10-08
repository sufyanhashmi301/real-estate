<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionAccount;

class TransactionAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('transactionAccount.index');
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
            'Trans_Acc_Name'=>'required',
            'PID'=>'required',
        ];
        $message=[
            'Trans_Acc_Name.required'=>'Name Required',
            'PID.required'=>'Head Account Required',
        ];
        $data=$request->except(['_token']);
        $id=$request->id;
        $this->validate($request, $rules, $message);
        try{
            if($id==0){
                $ret=TransactionAccount::create($data);
            }else{
                $ret=TransactionAccount::where('id', $id)->update($data);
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
        return TransactionAccount::with('subhead')->orderBy('id', 'DESC')
            ->paginate(15);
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
        return TransactionAccount::find($id);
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
        return TransactionAccount::destroy($id);
    }
}
