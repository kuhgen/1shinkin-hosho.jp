<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::paginate(20)
        ]);
    }
    
    public function create()
    {
        return view('admin.users.create');
    }
    
    public function store(StoreUserRequest $request)
    {
        $user = new User();

        $bank_name = $request->input('bank_name');
        $bank_code = $request->input('bank_code');
        
        $user_id = 'shinkin' . $bank_code;
        $password = 'kikin' . substr($bank_code, -3, 3);

        $user->bank_name = $bank_name;
        $user->bank_code = $bank_code;
        $user->user_id = $user_id;
        $user->password = $password;

        $user->save();

        return redirect()->route('admin.users.index')->with([
            'message' => '追加しました',
        ]);
    }

    public function show($id)
    {

    }

    public function edit($id)
    {

    }

    public function update(Request $request, $id)
    {

    }
    
    public function destroy($id)
    {
        
    }
}
