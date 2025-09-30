<?php

namespace App\Http\Controllers\admin;

use App\Models\Partner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class PartnerController extends Controller
{
    public function index(){
        $partners = Partner::latest()->get();
        return view('admin.partner.index',compact('partners'));
    }
    public function store(Request $request){
//        return $request;
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $partner = new Partner();
            $partner->name = $request->name;
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/partner/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $partner->image = $imageUrl;
            }
            $partner->serial = $request->serial;
            $partner->status = $request->status;
            $partner->add_user_id = auth()->user()->id;
            $partner->save();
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
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],

            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $partner = Partner::find($id);
            $partner->name = $request->name;
            if ($request->file('image')) {
                if (file_exists($partner->image)) {
                    unlink($partner->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/partner/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $partner->image = $imageUrl;
            }
            $partner->serial = $request->serial;
            $partner->status = $request->status;
            $partner->update_user_id = auth()->user()->id;
            $partner->save();
            return redirect()->route('admin.partner.index')->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $partner = Partner::find($id);
        if (file_exists($partner->image)) {
            unlink($partner->image);
        }
        $partner->delete();
        return back()->with('success','Delete Successfully.');
    }
}
