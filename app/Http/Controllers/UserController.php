<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;

class UserController extends Controller
{
    public function index(Request $request){
        $users = UserModel::all();
        return view('main.user.index', compact('users'));
    }
}
