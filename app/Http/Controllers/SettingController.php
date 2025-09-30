<?php

namespace App\Http\Controllers;

use App\Models\AboutDetail;
use App\Models\Setting;
use Illuminate\Http\Request;
use Exception;

class SettingController extends Controller
{
    public function index(){
        return view('admin.setting.index');
    }
    public function update(Request $request){
        try {
            $setting = Setting::first();
            $setting->website_name = $request->website_name;
            $setting->website_title = $request->website_title;
            if ($request->file('logo')){
                $logo = $request->file('logo');
                $logoExtension = $logo->getClientOriginalExtension();
                $logoName = time().'.'.$logoExtension;
                $directory = 'admin/img/setting/';
                $logo->move($directory,$logoName);
                $logoUrl = $directory.$logoName;
                $setting->logo = $logoUrl;
            }
            if ($request->file('icon')){
                $favicon = $request->file('icon');
                $faviconExtension = $favicon->getClientOriginalExtension();
                $faviconName = time().'.'.$faviconExtension;
                $directory = 'admin/img/setting/';
                $favicon->move($directory,$faviconName);
                $faviconUrl = $directory.$faviconName;
                $setting->icon = $faviconUrl;
            }
            $setting->office_hour = $request->office_hour;
            $setting->header_phone = $request->header_phone;
            $setting->footer_phone = $request->footer_phone;
            $setting->email = $request->email;
            $setting->whatsApp = $request->whatsApp;
            $setting->messenger = $request->messenger;
            $setting->facebook = $request->facebook;
            $setting->youtube = $request->youtube;
            $setting->linkedIn = $request->linkedIn;
            $setting->tiktok = $request->tiktok;
            $setting->twitter = $request->twitter;
            $setting->instagram = $request->instagram;
            $setting->address = $request->address;
            $setting->meta_title = $request->meta_title;
            $setting->meta_keyword = $request->meta_keyword;
            $setting->meta_description = $request->meta_description;
            $setting->meta_author = $request->meta_author;
            $setting->map = $request->map;
            $setting->footer_copyright = $request->footer_copyright;
            $setting->save();
            return back()->with('success','update success.');
        }
        catch (Exception $exception){
            return back()->with('error',$exception->getMessage());
        }
    }
    public function aboutUsUpdate(Request $request){
        try {
            $about = AboutDetail::first();
            $about->about_us = $request->about_us;
            $about->about_us_status = $request->about_us_status;
            $about->save();
            return back()->with('success','update success.');
        }
        catch (Exception $exception){
            return back()->with('error',$exception->getMessage());
        }
    }
    public function missionUpdate(Request $request){
        try {
            $mission = AboutDetail::first();
            $mission->mission = $request->mission;
            $mission->mission_status = $request->mission_status;
            $mission->save();
            return back()->with('success','update success.');
        }
        catch (Exception $exception){
            return back()->with('error',$exception->getMessage());
        }
    }
    public function visionUpdate(Request $request){
        try {
            $vision = AboutDetail::first();
            $vision->vision = $request->vision;
            $vision->vision_status = $request->vision_status;
            $vision->save();
            return back()->with('success','update success.');
        }
        catch (Exception $exception){
            return back()->with('error',$exception->getMessage());
        }
    }
    public function goalUpdate(Request $request){
        try {
            $goal = AboutDetail::first();
            $goal->goal = $request->goal;
            $goal->goal_status = $request->goal_status;
            $goal->save();
            return back()->with('success','update success.');
        }
        catch (Exception $exception){
            return back()->with('error',$exception->getMessage());
        }
    }
    public function successUpdate(Request $request){
        try {
            $success = Setting::first();
            $success->working_type = $request->working_type;
            $success->visa_processing = $request->visa_processing;
            $success->project_complete = $request->project_complete;
            $success->visa_consulting = $request->visa_consulting;
            $success->happy_client = $request->happy_client;
            $success->win_awards = $request->win_awards;
            $success->save();
            return back()->with('success','update success.');
        }
        catch (Exception $exception){
            return back()->with('error',$exception->getMessage());
        }
    }

}
