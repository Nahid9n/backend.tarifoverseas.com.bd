<?php

namespace App\Http\Controllers\admin;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class TestimonialController extends Controller
{
    public function index(){
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonial.index',compact('testimonials'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                'name' => 'required',
                'rating' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $testimonial = new Testimonial();
            $testimonial->name = $request->name;
            $testimonial->rating = $request->rating;
            $testimonial->serial = $request->serial;
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/testimonial/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $testimonial->image = $imageUrl;
            }
            $testimonial->message = $request->message;
            $testimonial->status = $request->status;
            $testimonial->add_user_id = auth()->user()->id;
            $testimonial->save();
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
                'rating' => 'required',
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    /*'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',*/
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $testimonial = Testimonial::find($id);
            $testimonial->name = $request->name;
            $testimonial->rating = $request->rating;
            $testimonial->serial = $request->serial;
            if ($request->file('image')) {
                if (file_exists($testimonial->image)) {
                    unlink($testimonial->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/testimonial/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $testimonial->image = $imageUrl;
            }
            $testimonial->message = $request->message;
            $testimonial->status = $request->status;
            $testimonial->update_user_id = auth()->user()->id;
            $testimonial->save();
            return redirect()->route('admin.testimonial.index')->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $testimonial = Testimonial::find($id);
        if (file_exists($testimonial->image)) {
            unlink($testimonial->image);
        }
        $testimonial->delete();
        return back()->with('success','Delete Successfully.');
    }
}
