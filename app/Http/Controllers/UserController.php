<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Scopes\UserDetail;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Remove Query Global scope 
        
        $users = User::withoutGlobalScope(UserDetail::class)->get();
        return $users;

        // Query Global Scope second method and Local Scope

        // $users = User::withoutGlobalScope(UserDetail::class)->get();
        // return $users;

        // $users = User::city('karachi')
        // ->get();
        // return $users;

        // Query Global Scope first method and Local Scope 

        // $users = User::select('id', 'name', 'email')
        // ->with('posts:title,description,user_id')
        // ->city('karachi')
        // ->get();
        // return $users;

        // $users = User::with('posts:title,description,user_id')->city('karachi')->get();
        // return $users;

        // $users = User::with('posts')->city('multan')->get();
        // return $users;

        // Query Global Scope

        $users = User::with('posts')->get();
        return $users;

        // Query Local Scope
        // $users = User::with('posts')->sort()->get();
        // return $users;

        // whereIn()

        // $users = User::with('posts')->city(['karachi', 'lahore'])->active()->get();
        // return $users;

        // $users = User::with('posts')->city('karachi')->active()->get();
        // return $users;

        // $users = User::with('posts')->whereCity('karachi')->active()->get();
        // return $users;

        // with query scope

        // $users = User::with('posts')->active()->get();
        // return $users;

        // with simple query

        // $users = User::with('posts')->where('status',1)->get();
        // return $users;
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
