<?php

namespace App\Http\Controllers\admin;

use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class BlogController extends Controller
{
    public function index(){
        $blogs = Blog::latest()->get();
        return view('admin.blog.index',compact('blogs'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                'title' => 'required',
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
            $blog = new Blog();
            $blog->title = $request->title;
            $blog->slug = $request->slug;
            if ($request->image) {
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/blog/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $blog->image = $imageUrl;
            }

            $blog->serial = $request->serial;
            $blog->published_date = $request->published_date;
            $blog->short_description = $request->short_description;
            $blog->long_description = $request->long_description;
            $blog->status = $request->status;
            $blog->add_user_id = auth()->user()->id;
            $blog->save();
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
            $blog = Blog::find($id);
            $blog->title = $request->title;
            $blog->slug = $request->slug;
            if ($request->file('image')) {
                if (file_exists($blog->image)) {
                    unlink($blog->image);
                }
                $image = $request->file('image');
                $imageExtension = $image->getClientOriginalExtension();
                $imageName = rand().'.'.$imageExtension;
                $directory = "admin/img/blog/";
                $image->move($directory,$imageName);
                $imageUrl = $directory.$imageName;
                $blog->image = $imageUrl;
            }

            $blog->serial = $request->serial;
            $blog->published_date = $request->published_date;
            $blog->short_description = $request->short_description;
            $blog->long_description = $request->long_description;
            $blog->status = $request->status;
            $blog->update_user_id = auth()->user()->id;
            $blog->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $blog = Blog::find($id);
        if (file_exists($blog->image)) {
            unlink($blog->image);
        }
        $blog->delete();
        return back()->with('success','Delete Successfully.');
    }
}
