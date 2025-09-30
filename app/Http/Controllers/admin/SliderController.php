<?php

namespace App\Http\Controllers\admin;

use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class SliderController extends Controller
{
    public function index(){
        $sliders = Slider::latest()->get();
        return view('admin.slider.index',compact('sliders'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $slider = new Slider();
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/slider/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $slider->image = $imageUrl;
            }
            $slider->serial = $request->serial;
            $slider->open_new_tab = $request->open_new_tab;
            $slider->redirect_link = $request->redirect_link;
            $slider->heading_text = $request->heading_text;
            $slider->body_text = $request->body_text;
            $slider->heading_text_color = $request->heading_text_color;
            $slider->body_text_color = $request->body_text_color;
            $slider->status = $request->status;
            $slider->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                "image" => [
                    'image',
                    'mimes:jpg,png,jpeg,gif,svg,webp',
                    'dimensions:min_width=416,min_height=392,max_width=2560,max_height=2560',
                ],

            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $slider = Slider::find($id);
            if ($request->file('image')) {
                if (file_exists($slider->image)) {
                    unlink($slider->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/slider/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $slider->image = $imageUrl;
            }
            $slider->serial = $request->serial;
            $slider->open_new_tab = $request->open_new_tab;
            $slider->redirect_link = $request->redirect_link;
            $slider->heading_text = $request->heading_text;
            $slider->body_text = $request->body_text;
            $slider->heading_text_color = $request->heading_text_color;
            $slider->body_text_color = $request->body_text_color;
            $slider->status = $request->status;
            $slider->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $slider = Slider::find($id);
        if (file_exists($slider->image)) {
            unlink($slider->image);
        }
        $slider->delete();
        return back()->with('success','Delete Successfully.');
    }
}
