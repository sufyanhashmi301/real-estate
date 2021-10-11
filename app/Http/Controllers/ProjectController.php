<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       return view('projects.index');
        // $data = Project::orderBy('id','DESC')->paginate(5);
		// return view('projects.index',compact('data'))
		// ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function fetchproject()
    {
        $projects = Project::all();
        return response()->json([
            'projects'=>$projects,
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
            'project_name'=> 'required|max:191',
            'project_type'=>'required|max:191',
            'project_location'=>'required|max:191',
            'project_land'=>'required',
            'project_value'=>'required',
            'project_desc'=>'required|max:250',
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
            $project = new Project;
            $project->project_name = $request->input('project_name');
            $project->project_type = $request->input('project_type');
            $project->project_location = $request->input('project_location');
            $project->project_land = $request->input('project_land');
            $project->project_value = $request->input('project_value');
            $project->project_desc = $request->input('project_desc');
            $project->save();
            return response()->json([
                'status'=>200,
                'message'=>'Project Added Successfully.'
            ]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $project = Project::find($id);
        if($project)
        {
            return response()->json([
                'status'=>200,
                'project'=> $project,
            ]);
        }
        else
        {
            return response()->json([
                'status'=>404,
                'message'=>'No Project Found.'
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'project_name'=> 'required|max:191',
            'project_type'=>'required|max:191',
            'project_location'=>'required|max:191',
            'project_land'=>'required',
            'project_value'=>'required',
            'project_desc'=>'required|max:250',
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
            $project = Project::find($id);
            if($project)
            {
                $project->project_name = $request->input('project_name');
                $project->project_type = $request->input('project_type');
                $project->project_location = $request->input('project_location');
                $project->project_land = $request->input('project_land');
                $project->project_value = $request->input('project_value');
                $project->project_desc = $request->input('project_desc');
                $project->update();
                return response()->json([
                    'status'=>200,
                    'message'=>'Project Updated Successfully.'
                ]);
            }
            else
            {
                return response()->json([
                    'status'=>404,
                    'message'=>'No Project Found.'
                ]);
            }

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Project  $project
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $project = Project::find($id);
        if($project)
        {
            $project->delete();
            return response()->json([
                'status'=>200,
                'message'=>'Project Deleted Successfully.'
            ]);
        }
        else
        {
            return response()->json([
                'status'=>404,
                'message'=>'No Project Found.'
            ]);
        }
    }
}
