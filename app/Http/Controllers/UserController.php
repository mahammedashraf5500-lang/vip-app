<?php

namespace App\Http\Controllers;

use Controller;

class UserController extends Controller
{
    public function index()
    {
        return view('users.view');
    }
    public function add_form()
    {
        return view('users.add');
    }

    public function store()
    {
        return view('inserted');
    }
    public function edit_form()
    {
        return view('users.edit');
    }
    public function update()
    {
        return view('updated');
    }
    public function remove()
    {
        return view('deleted');
    }

}
