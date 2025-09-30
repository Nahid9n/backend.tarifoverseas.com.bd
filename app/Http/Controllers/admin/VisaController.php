<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Visa;
use App\Models\VisaType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use function PHPUnit\Runner\validate;
use Exception;
use Illuminate\Support\Str;


class VisaController extends Controller
{
    public function visaTypeIndex(){
        $visaTypes = VisaType::latest()->get();
        return view('admin.visa_type.index',compact('visaTypes'));
    }
    public function visaTypeStore(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=880,min_height=280,max_width=2560,max_height=2560',*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $visaType = new VisaType();
            $visaType->name = $request->name;
            $visaType->slug = $request->slug;
            $visaType->serial = $request->serial;

            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/visa_type/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $visaType->image = $imageUrl;
            }

            $visaType->description = $request->description;
            $visaType->status = $request->status;
            $visaType->save();

            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function visaTypeUpdate(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=880,min_height=280,max_width=2560,max_height=2560',*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $visaType = VisaType::find($id);
            $visaType->name = $request->name;
            $visaType->slug = $request->slug;
            $visaType->serial = $request->serial;
            if ($request->file('image')) {
                if (file_exists($visaType->image)) {
                    unlink($visaType->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/visa_type/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $visaType->image = $imageUrl;
            }

            $visaType->description = $request->description;
            $visaType->status = $request->status;
            $visaType->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function visaTypeDestroy($id){
        try {
            $visaType = VisaType::find($id);
            if (file_exists($visaType->image)) {
                unlink($visaType->image);
            }
            $visaType->delete();
            return back()->with('success','Delete Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function index(){
        $visas = Visa::latest()->get();
        return view('admin.visa.index',compact('visas'));
    }
    public function create(){
        $visaTypes = VisaType::where('status',1)->get();
        return view('admin.visa.add',compact('visaTypes'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
               'visa_type_id' => 'required',
               'name' => 'required',
               'slug' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $visa = new Visa();
            $visa->visa_type_id = $request->visa_type_id;
            $visa->name = $request->name;
            $visa->slug = $request->slug;
            $visa->serial = $request->serial;
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/visa/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $visa->image = $imageUrl;
            }

            $visa->short_description = $request->short_description;
            $visa->long_description = $request->long_description;
            $visa->status = $request->status;
            $visa->add_user_id = auth()->user()->id;
            $visa->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function edit($slug){
        $visa = Visa::where('slug',$slug)->first();
        $visaTypes = VisaType::where('status',1)->get();
        return view('admin.visa.edit',compact('visaTypes','visa'));
    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'visa_type_id' => 'required',
                'name' => 'required',
                'slug' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $visa = Visa::find($id);
            $visa->name = $request->name;
            $visa->slug = $request->slug;
            $visa->serial = $request->serial;
            if ($request->file('image')) {
                if (file_exists($visa->image)) {
                    unlink($visa->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/visa/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $visa->image = $imageUrl;
            }
            $visa->short_description = $request->short_description;
            $visa->long_description = $request->long_description;
            $visa->status = $request->status;
            $visa->update_user_id = auth()->user()->id;
            $visa->save();
            return redirect()->route('admin.visa.index')->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $visa = Visa::find($id);
        if (file_exists($visa->image)) {
            unlink($visa->image);
        }
        $visa->delete();
        return back()->with('success','Delete Successfully.');
    }

}
