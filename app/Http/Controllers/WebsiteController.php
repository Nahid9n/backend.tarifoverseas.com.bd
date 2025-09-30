<?php

namespace App\Http\Controllers;

use App\Models\AboutDetail;
use App\Models\Blog;
use App\Models\Facility;
use App\Models\FAQ;
use App\Models\FaqCategory;
use App\Models\Newsletter;
use App\Models\Partner;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\Visa;
use App\Models\VisaImigrationInstruction;
use App\Models\VisaType;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index(){
        return "asa";
    }
    public function about(){
        $about = AboutDetail::first();
        return response()->json($about);
    }
    public function settings()
    {
        $setting = Setting::first();
        return response()->json($setting);
    }
    public function sliders(){
        $sliders = Slider::where('status',1)->orderBy('serial','asc')->get();
        return response()->json($sliders);
    }
    public function facilities(){
        $facilities = Facility::where('status',1)->get();
        return response()->json($facilities);
    }
    public function visaType(){
        $visaTypes = VisaType::where('status',1)->orderBy('serial','asc')->get();
        return response()->json($visaTypes);
    }
    public function visaByType($slug)
    {
        $visaByType = VisaType::where('status', 1)->where('slug', $slug)->first();
        if (!$visaByType) {
            return response()->json(['message' => 'Visa type not found.'], 404);
        }
        $visaByTypes = Visa::where('status', 1)->orderBy('serial','asc')->where('visa_type_id', $visaByType->id)->get();
        return response()->json([
            'visa_type_name' => $visaByType->name,
            'visas' => $visaByTypes
        ]);
    }
    public function visaDetail($slug){
        $visaDetail = Visa::where('status',1)->where('slug',$slug)->first();
        return response()->json($visaDetail);
    }
    public function visaInstruction(){
        $visaInstructions = VisaImigrationInstruction::where('status',1)->orderBy('serial','asc')->get();
        return response()->json($visaInstructions);
    }
    public function partners(){
        $partners = Partner::where('status',1)->get();
        return response()->json($partners);
    }
    public function blogHome(){
        $blogs = Blog::where('status',1)->orderBy('serial','asc')->take(3)->get();
        return response()->json($blogs);
    }
    public function blogs(){
        $blogs = Blog::where('status',1)->orderBy('serial','asc')->get();
        return response()->json($blogs);
    }
    public function blogDetails($slug){
        $blog = Blog::with('addedUser')->where('status',1)->where('slug',$slug)->first();
        return response()->json($blog);
    }
    public function getRecentPosts()
    {
        $recentPosts = Blog::with('addedUser')->where('status', 1)->latest()->orderBy('serial','asc')->limit(5)->get();
        return response()->json($recentPosts);
    }
    public function testimonial()
    {
        $testimonials = Testimonial::where('status', 1)->latest()->orderBy('serial','asc')->limit(5)->get();
        return response()->json($testimonials);
    }
    public function newsLetterFront(Request $request)
    {
        $news = new Newsletter();
        $news->email = $request->email;
        $news->status = 1;
        $news->save();

        return response()->json('message');
    }
    public function faqsByCategory()
    {
        $categories = FaqCategory::with('faqs')->where('status',1)->get();
        return response()->json($categories);
    }
    public function faqHome()
    {
        $faqs = FAQ::where('status',1)->take(6)->get();
        return response()->json($faqs);
    }
}
