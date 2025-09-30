<?php

namespace App\Http\Controllers\admin;

use App\Models\Service;
use App\Models\ServiceType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Exception;

class ServiceController extends Controller
{
    public function serviceTypeIndex(){
        $serviceTypes = ServiceType::latest()->get();
        return view('admin.service_type.index',compact('serviceTypes'));
    }
    public function serviceTypeStore(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $serviceType = new ServiceType();
            $serviceType->name = $request->name;
            $serviceType->serial = $request->serial;
            $serviceType->status = $request->status;
            $serviceType->add_user_id = auth()->user()->id;
            $serviceType->save();

            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function serviceTypeUpdate(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $serviceType = ServiceType::find($id);
            $serviceType->name = $request->name;
            $serviceType->serial = $request->serial;
            $serviceType->status = $request->status;
            $serviceType->update_user_id = auth()->user()->id;
            $serviceType->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function serviceTypeDestroy($id){
        try {
            $serviceType = ServiceType::find($id);
            $serviceType->delete();
            return back()->with('success','Delete Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function index(){
        $services = Service::latest()->get();
        $serviceTypes = ServiceType::orderBy('name')->get();
        return view('admin.service.index',compact('services','serviceTypes'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                'service_type_id' => 'required',
                'name' => 'required',
                'slug' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $service = new service();
            $service->service_type_id = $request->service_type_id;
            $service->name = $request->name;
            $service->slug = $request->slug;
            $service->serial = $request->serial;
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/service/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $service->image = $imageUrl;
            }

            $service->short_description = $request->short_description;
            $service->long_description = $request->long_description;
            $service->status = $request->status;
            $service->add_user_id = auth()->user()->id;
            $service->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'service_type_id' => 'required',
                'name' => 'required',
                'slug' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $service = Service::find($id);
            $service->service_type_id = $request->service_type_id;
            $service->name = $request->name;
            $service->slug = $request->slug;
            $service->serial = $request->serial;
            if ($request->file('image')) {
                if (file_exists($service->image)) {
                    unlink($service->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/service/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $service->image = $imageUrl;
            }
            $service->short_description = $request->short_description;
            $service->long_description = $request->long_description;
            $service->status = $request->status;
            $service->update_user_id = auth()->user()->id;
            $service->save();
            return redirect()->route('admin.service.index')->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $service = service::find($id);
        if (file_exists($service->image)) {
            unlink($service->image);
        }
        $service->delete();
        return back()->with('success','Delete Successfully.');
    }
}
