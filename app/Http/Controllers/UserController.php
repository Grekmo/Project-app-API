<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with(['projects', 'tasks'])->get();
        if ($users) {
            return response()->json([
                'status' => 200,
                'users' => $users,
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'message' => 'No users found',
            ], 404);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'cin' => 'required|string|max:10|unique:users,cin', //'cin' => '..|unique:users,cin' = 'unique:users' 7int smiya dyal column = smiya field request
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' =>  ['required', 'regex:/^0[0-9]{9}$/', 'unique:users,phone'],
            'role' => 'required|in:employee,manager,admin',
            //'image' => 'required|image|mimies:jpg,png,jpeg|max:2048',
            'description' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors(),
            ], 422);
        }else{
            $user = User::create([
                'name' => $request->name,
                'cin' => $request->cin,
                'email' => $request->email,
                'phone' => $request->phone,
                'role' => $request->role,
                //'image' => $request->image,
                'description' => $request->description,
                'password' => $request->password,// Hash kayan f USER MODEL 
            ]);
            if ($user) {
                return response()->json([
                    'status' => 200,
                    'message' => 'User created successfully',
                    'user' => $user,
                ], 200);
            }else{
                return response()->json([
                    'status' => 400,
                    'message' => 'User not created',
                ], 400);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with(['projects','managerProject', 'tasks'])->find($id);
        if ($user) {
            return response()->json([
                'status' => 200,
                'user' => $user,
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'message' => 'User not found',
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with(['projects','managerProject', 'tasks'])->find($id);
        if ($user) {
            return response()->json([
                'status' => 200,
                'user' => $user,
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'message' => 'User not found',
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'cin' => 'required|string|max:10|unique:users,cin',
            'email' => 'required|string|email|max:255|unique:users,email'. $id,
            'phone' =>  ['required', 'regex:/^0[0-9]{9}$/', 'unique:users,phone'. $id],
            'role' => 'required|in:employee,manager,admin',
            //'image' => 'required|image|mimies:jpg,png,jpeg|max:2048',
            'description' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors(),
            ], 422);
        }else{
            $user = User::find($id);
            $user->update([
                'name' => $request->name,
                'cin' => $request->cin,
                'email' => $request->email,
                'phone' => $request->phone,
                'role' => $request->role,
                //'image' => $request->image,
                'description' => $request->description,
                'password' => $request->password,
            ]);
        }if ($user) {
            return response()->json([
                'status' => 200,
                'message' => 'User updated successfully',
                'user' => $user,
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'message' => 'User not updated',
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return response()->json([
                'status' => 200,
                'message' => 'User deleted successfully',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'message' => 'User not found',
            ], 404);
        }
    }
}
