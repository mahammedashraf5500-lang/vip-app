<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller ;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $admins = DB:: table('admins')->get();
         return view('admin.view' , compact("admins"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      return view('admin.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
    DB::table("admin")->insert([
    "name" => $request->name,
    "email" => $request->email,
    "password" => Hash::make($request->password),
    "age" => $request->age,
    "gender" => $request->gender
    ]);
    return to_route('admin.index') ;
    }

    /**
     * Display the specified resource.
     */


    
    public function edit(string $id)
    {
        return view('admin.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return view('updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return view('deleted');
    }
}
