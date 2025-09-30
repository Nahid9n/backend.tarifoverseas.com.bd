<?php

namespace App\Http\Controllers\admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Validator;

use function Symfony\Component\Console\Style\success;

class AdminAuthController extends Controller
{
    public function index(){
        if (auth()->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }
    public function login(Request $request){
        $credentials = $request->only('email', 'password');

        if (Auth::guard('web')->attempt($credentials)) {
            return redirect()->route('admin.dashboard')->with('success','Login Success.');
        }
        return back()->with('error','Invalid credentials');
    }
    public function logout(){
        Auth::guard('web')->logout();
        return redirect()->route('admin.login.index')->with('success','Logout Success.');
    }
    public function changePassword(){
        return view('admin.auth.password');
    }
    public function changePasswordConfirm(Request $request){
        $validate = Validator::make($request->all(), [
            'password' => 'min:6|required_with:confirm_password|same:confirm_password',
            'confirm_password' => 'min:6'
        ]);
        if ($validate->fails()) {
            return redirect()->back()->with('error',$validate->getMessageBag()->first());
        }
        $user = User::find(auth()->user()->id);

        if (password_verify($request->old_password,$user->password)){
            $user->password = bcrypt($request->password);
            $user->save();
            return back()->with('message','Password Change Successfully.');
        }
        else{
            return back()->with('error','Old Password Not Matched.');
        }
    }
}
