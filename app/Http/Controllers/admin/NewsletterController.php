<?php

namespace App\Http\Controllers\admin;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class NewsletterController extends Controller
{
    public function index(){
        $newsletters = Newsletter::latest()->get();
        return view('admin.newsletter.index',compact('newsletters'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "email" => "required",
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $newsletter = new Newsletter();
            $newsletter->email = $request->email;
            $newsletter->phone = $request->phone;
            $newsletter->status = $request->status;
            $newsletter->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                "email" => "required",
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $newsletter = Newsletter::find($id);
            $newsletter->email = $request->email;
            $newsletter->phone = $request->phone;
            $newsletter->status = $request->status;
            $newsletter->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $newsletter = Newsletter::find($id);
        $newsletter->delete();
        return back()->with('success','Delete Successfully.');
    }
}
