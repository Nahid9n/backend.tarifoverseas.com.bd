<?php

namespace App\Http\Controllers\admin;

use App\Models\FAQ;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Exception;

class FAQController extends Controller
{
    public function faqCategoryIndex(){
        $faqCategories = FaqCategory::latest()->get();
        return view('admin.faq_category.index',compact('faqCategories'));
    }
    public function faqCategoryStore(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                'name_bangla' => 'required',
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $faqCategory = new FaqCategory();
            $faqCategory->name_bangla = $request->name_bangla;
            $faqCategory->name_english = $request->name_english;
            $faqCategory->add_user_id = auth()->user()->id;
            $faqCategory->status = $request->status;
            $faqCategory->save();

            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function faqCategoryUpdate(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'name_bangla' => 'required',
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $faqCategory = FaqCategory::find($id);
            $faqCategory->name_bangla = $request->name_bangla;
            $faqCategory->name_english = $request->name_english;
            $faqCategory->update_user_id = auth()->user()->id;
            $faqCategory->status = $request->status;
            $faqCategory->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function faqCategoryDestroy($id){
        try {
            $faqCategory = FaqCategory::find($id);
            $faqCategory->delete();
            return back()->with('success','Delete Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function index(){
        $faqs = FAQ::latest()->get();
        $faqCategories = FaqCategory::where('status',1)->get();
        return view('admin.faq.index',compact('faqs','faqCategories'));
    }
    public function store(Request $request){
//        return $request;
        try {
            $validate = Validator::make($request->all(),[
                'faq_category_id' => 'required',
                'question' => 'required',
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $faq = new FAQ();
            $faq->faq_category_id = $request->faq_category_id;
            $faq->question = $request->question;
            $faq->answer = $request->answer;
            $faq->serial = $request->serial;
            $faq->status = $request->status;
            $faq->add_user_id = auth()->user()->id;
            $faq->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }

    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                'faq_category_id' => 'required',
                'question' => 'required',
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $faq = FAQ::find($id);
            $faq->faq_category_id = $request->faq_category_id;
            $faq->question = $request->question;
            $faq->answer = $request->answer;
            $faq->serial = $request->serial;
            $faq->status = $request->status;
            $faq->update_user_id = auth()->user()->id;
            $faq->save();
            return redirect()->route('admin.faq.index')->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $faq = FAQ::find($id);
        $faq->delete();
        return back()->with('success','Delete Successfully.');
    }
}
