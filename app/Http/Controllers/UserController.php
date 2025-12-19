<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class UserController extends ControllerBase
{
    public function __construct(User $user){
        $this->model = $user;
    }

    public function showLoginForm(){
        return view('backend.login.login');
    }
    public function loginUser(Request $request){
        $user = User::where('user_account', $request->user_account)->first();

        if (!$user) {
            return response()->json([
                'error' => 'Tài khoản không tồn tại!'
            ], 401);
        }
    
        if (!Hash::check($request->user_password, $user->user_password)) {
            return response()->json([
                'error' => 'Mật khẩu không đúng!'
            ], 401);
        }
        return response()->json([
            'message' => 'Đăng nhập thành công!',
            'user' => $user
        ]);
    }

    public function showRegisterForm(){
        return view('backend.register.register');
    }

    public function registerUser(Request $request){
        $validator = Validator::make($request->all(), [
            'user_fullname' => 'required|string|max:255',
            'user_account'  => 'required|string|max:255|unique:user,user_account',
            'user_password' => 'required|string|min:6',
            'phone_number'  => 'required|numeric'
        ], [
            'user_account.unique' => 'Tài khoản đã tồn tại!',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'error'  => $validator->errors()
            ], 422);
        }


        User::create([
            'user_id' => Str::uuid()->toString(), 
            'user_fullname' => $request->user_fullname,
            'user_account' => $request->user_account,
            'user_password' =>bcrypt($request->user_password), 
            'phone_number' => $request->phone_number,
            'role' => 1
        ]);

        return response()->json([
            'message' => 'Đăng ký thành công!'
        ]);
    }

    public function checkRoleAdmin($id)
    {
        $user = User::find($id);

        if (!$user) {
            abort(404, 'Không tìm thấy user');
        }

        if ($user->role != 2) {
            abort(403, 'Bạn không có quyền vào trang này');
        }
        $view = request()->route('view');
        return view($view);
    }
}
