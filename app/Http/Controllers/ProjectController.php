<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Project::class);// LARAVEL Automatiquement kaymchi l ProjectPolicy function'viewAny

        $projects = Project::with(['manager','tasks','employees'])->get();
        //$projects = Project::with(['tasks', 'employees', 'manager'])->get(); //tasks/employees/manager --> Relations f Project Model
        if ($projects) {
            return response()->json([
                'status' => 200,
                'projects' => $projects,
            ], 200);
        }else {
            return response()->json([
                'status' => 404,
                'message' => 'No projects found',
            ], 404);
        }
    }
    public function myProjects()
    {
        $myProjects = Project::where('manager_id', auth()->id())->with(['tasks', 'employees', 'manager'])->get();

        return response()->json([
            'status' => 200,
            'projects' => $myProjects
        ]);     
        if ($myProjects->isEmpty()) {
            return response()->json([
                'status' => 404,
                'message' => 'No projects found',
            ], 404);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Project::class);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Project::class);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'status' => 'required|in:to_do,in_progress,completed',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'manager_id' => 'required|exists:users,id',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors(),
            ], 422);
        }else {
            $project = Project::create([
                'name' => $request->name,
                'status' => $request->status,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'manager_id' => $request->manager_id,
            ]);
        }
        if ($project) {
            return response()->json([
                'status' => 200,
                'message' => 'Project created successfully',
                'project' => $project,
            ], 200);
        }else {
            return response()->json([
                'status' => 404,
                'message' => 'Project not created',
            ], 404);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::with(['tasks', 'employees', 'manager'])->find($id);

        if ($project) {
            $this->authorize('view', $project);
            return response()->json([
                'status' => 200,
                'project' => $project,
            ], 200);
        }else {
            return response()->json([
                'status' => 404,
                'message' => 'Project not found',
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::with(['tasks', 'employees', 'manager'])->find($id);
        $this->authorize('update', $project);
        if ($project) {
            return response()->json([
                'status' => 200,
                'project' => $project,
            ], 200);
        }else {
            return response()->json([
                'status' => 404,
                'message' => 'Project not found',
            ], 404);
        }
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);
        if (auth()->user()->role === 'admin') {
            $this->authorize('update', $project); // $project li f policy
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'status' => 'required|in:to_do,in_progress,completed',
                'description' => 'required|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'manager_id' => 'required|exists:users,id',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 422,
                    'errors' => $validator->errors(),
                ], 422);
            }else {
                $project->update([
                    'name' => $request->name,
                    'status' => $request->status,
                    'description' => $request->description,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'manager_id' => $request->manager_id,
                ]);
                return response()->json([
                    'status' => 200,
                    'message' => 'project updated successfully',
                    'project' => $project,
                ], 200);
            }
        }elseif (auth()->user()->role === 'manager') {
            $this->authorize('update', $project);
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:to_do,in_progress,completed',
                'description' => 'required|string',
                //PARITE EMPLOYEE
                'employees' => 'required|array', // Exemple  : "employees": [3, 5, 8]
                'employees.*' => 'required|exists:users,id', // .* : Every element in the array must be a valid user id
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 422,
                    'errors' => $validator->errors(),
                ], 422);
            }else{
                $project->update([
                    'status' => $request->status,
                    'description' => $request->description,
                ]);
                if ($request->has('employees')) { //$project->employees() = REALTION F PROJECT MODEL
                    $project->employees()->sync($request->employees); 
                    /*$project->employees()->sync([2,4,5]); = Function katkhli ghir l employee li 3endhom par example 
                        ID(2,4,5) lier m3a had l project / sync : katzid / katmsse7 / katkhli l users li khass 
                    */
                }
                return response()->json([
                    'status' => 200,
                    'message' => 'project updated successfully',
                    'project' => $project,
                ], 200);
            }
        }
        return response()->json([
            'status' => 403,
            'message' => 'You are not authorized to update this project',
        ], 403);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->authorize('delete', Project::class);
        $project = Project::find($id);
        if ($project) {
            $project->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Project deleted successfully',
            ], 200);
        }else {
            return response()->json([
                'status' => 404,
                'message' => 'Project Not Found',
            ], 404);
        }
    }
}
