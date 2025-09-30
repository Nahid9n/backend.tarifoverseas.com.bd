<?php

namespace App\Http\Controllers\admin;

use App\Models\Blog;
use App\Models\FAQ;
use App\Models\Newsletter;
use App\Models\Office;
use App\Models\Partner;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Visa;
use App\Models\VisaType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(){
        $countUser = User::count();
        $countBlog = Blog::count();
        $countFaq = FAQ::count();
        $countNewsletter = Newsletter::count();
        $countOffice = Office::count();
        $countPartner = Partner::count();
        $countSlider = Partner::count();
        $countService = Service::count();
        $countTestimonial = Testimonial::count();
        $countVisaType = VisaType::count();
        $countVisa = Visa::count();
        return view('admin.dashboard.index',compact('countUser','countBlog',
            'countFaq','countNewsletter','countOffice',
            'countPartner','countSlider','countService','countTestimonial',
            'countVisaType','countVisa'));
    }
    public function user(){
        $users = User::get();
        return response($users);
//        return view('admin.dashboard.index');
    }

}
