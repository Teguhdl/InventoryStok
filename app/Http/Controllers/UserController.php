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
    public function create() {
        return view('main.user.create');
    }

    public function store(Request $request) {
        $request->validate([
            'username' => 'required|unique:user,username',
            'nama_user' => 'required',
            'password' => 'required|min:5',
            'akses' => 'required|array',
        ]);
    
        UserModel::create([
            'username' => $request->username,
            'nama_user' => $request->nama_user,
            'password' => md5($request->password),
            'akses' => $request->akses ? implode(',', $request->akses) : ''

        ]);
    
        return redirect('/user')->with('success', 'User created successfully!');
    }
    

    public function edit($id) {
        $user = UserModel::findOrFail($id);
        return view('main.user.edit', compact('user'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'username' => 'required|unique:user,username,'.$id.',id_user',
            'nama_user' => 'required',
        ]);
    
        $user = UserModel::findOrFail($id);
    
        $user->username = $request->username;
        $user->nama_user = $request->nama_user;
    
        if ($request->password) {
            $user->password = md5($request->password);
        }
    
        $user->akses = $request->akses ? implode(',', $request->akses) : '';
    
        $user->save();
    
        return redirect('/user')->with('success', 'User updated successfully!');
    }
}
