<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $with_trashed = $request->withTrashed;
        $bank_name = $request->bank_name;
        
        $users = $with_trashed ? User::withTrashed()->orderBy('bank_code', 'asc') : User::orderBy('bank_code', 'asc');
        //$users = $bank_name ? $users->where('bank_name', $bank_name ) : $users;
        $users = $bank_name ? $users->where('bank_name', "LIKE", "%$bank_name%" ) : $users;
        
        return view('admin.users.index', [
            'users' => $users->paginate(20),
            'bank_name' => $bank_name
        ]);
    }
    /**
     * 銀行コード一覧表示
     */
    public function indexBankCode(Request $request)
    {
        
        $users = User::orderBy('bank_code', 'asc');

        return view('admin.bank_code.index', [
            'users' => $users->paginate(20),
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

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {   
        $bank_name = $request->input('bank_name');
        // Laravel は空文字列の場合はnullを代入する
        $password = $request->input('password');

        $user->bank_name = $bank_name;
        $user->password = $password;

        $user->save();
        return redirect()->route('admin.users.index')->with([
            'message' => '更新しました',
        ]);

    }
    
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with([
            'message' => '削除しました',
        ]);
    }
}
