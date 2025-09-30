<?php

namespace App\Http\Controllers\admin;

use App\Models\Facility;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class FacilityController extends Controller
{
    public function index(){
        $facilities = Facility::latest()->get();
        return view('admin.facility.index',compact('facilities'));
    }

    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "title" => "required",
                "icon" => [
                    'required',
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560'*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $facility = new Facility();
            $facility->title = $request->title;
            $facility->details = $request->details;
            if ($request->icon) {
                $icon = $request->file('icon');
                $iconExtension = $icon->getClientOriginalExtension();
                $iconName = rand().'.'.$iconExtension;
                $directory = "admin/img/facility/";
                $icon->move($directory,$iconName);
                $iconUrl = $directory.$iconName;
                $facility->icon = $iconUrl;
            }
            $facility->status = $request->status;
            $facility->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'title' => 'required',
                "icon" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                ],

            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $facility = Facility::find($id);
            $facility->title = $request->title;
            $facility->details = $request->details;
            if ($request->file('icon')) {
                if (file_exists($facility->icon)) {
                    unlink($facility->icon);
                }
                $icon = $request->file('icon');
                $iconExtension = $icon->getClientOriginalExtension();
                $iconName = rand().'.'.$iconExtension;
                $directory = "admin/img/facility/";
                $icon->move($directory,$iconName);
                $iconUrl = $directory.$iconName;
                $facility->icon = $iconUrl;
            }
            $facility->status = $request->status;
            $facility->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $facility = Facility::find($id);
        if (file_exists($facility->icon)) {
            unlink($facility->icon);
        }
        $facility->delete();
        return back()->with('success','Delete Successfully.');
    }
}
