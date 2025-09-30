<?php

namespace App\Http\Controllers\admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class UserController extends Controller
{
    public function index(){
        $users = User::where('role','user')->latest()->get();
        return view('admin.user.index',compact('users'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "name" => "required|min:3",
                "email" => "required|unique:users,email",
                'password' => 'required|min:8|required_with:confirm_password|same:confirm_password',
                'confirm_password' => 'required|min:8',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->role = 'user';
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/user/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $user->image = $imageUrl;
            }
            $user->status = $request->status;
            $user->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
                'email' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',*/
                ],

            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            if (empty($request->password)){
                $user->password = $user->password;
            }
            else{
                $user->password = bcrypt($request->password);
            }
            if ($request->file('image')) {
                if (file_exists($user->image)) {
                    unlink($user->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/user/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $user->image = $imageUrl;
            }
            $user->status = $request->status;
            $user->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $user = User::find($id);
        if (file_exists($user->image)) {
            unlink($user->image);
        }
        $user->delete();
        return back()->with('success','Delete Successfully.');
    }
    public function profile(){
        return view('admin.user.profile');
    }
    public function profileImageUpdate(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',*/
                ],

            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $user = User::find(auth()->user()->id);
            $user->name = $user->name;
            $user->email = $user->email;
            $user->password = $user->password;
            if ($request->file('image')) {
                if (file_exists($user->image)) {
                    unlink($user->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/user/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $user->image = $imageUrl;
            }
            $user->save();
            return back()->with('success','Profile Picture Change Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function profileUpdate(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
                'email' => 'required',
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $user = User::find(auth()->user()->id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = $user->password;
            $user->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
}
