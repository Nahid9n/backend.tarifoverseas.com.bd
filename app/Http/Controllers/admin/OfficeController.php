<?php

namespace App\Http\Controllers\admin;

use App\Models\Office;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class OfficeController extends Controller
{
    public function index(){
        $offices = Office::latest()->get();
        return view('admin.office.index',compact('offices'));
    }
    public function store(Request $request){
//        return $request;
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
                'location' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $office = new Office();
            $office->name = $request->name;
            $office->location = $request->location;
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/office/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $office->image = $imageUrl;
            }
            $office->contact = $request->contact;
            $office->serial = $request->serial;
            $office->status = $request->status;
            $office->add_user_id = auth()->user()->id;
            $office->save();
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
                'location' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],

            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $office = Office::find($id);
            $office->name = $request->name;
            $office->location = $request->location;
            if ($request->file('image')) {
                if (file_exists($office->image)) {
                    unlink($office->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/office/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $office->image = $imageUrl;
            }
            $office->contact = $request->contact;
            $office->serial = $request->serial;
            $office->status = $request->status;
            $office->update_user_id = auth()->user()->id;
            $office->save();
            return redirect()->route('admin.office.index')->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $office = Office::find($id);
        if (file_exists($office->image)) {
            unlink($office->image);
        }
        $office->delete();
        return back()->with('success','Delete Successfully.');
    }
}
