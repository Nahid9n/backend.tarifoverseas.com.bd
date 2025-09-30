<?php

namespace App\Http\Controllers\admin;

use App\Models\FreeConsultation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class FreeConsultationController extends Controller
{
    public function index(){
        $freeConsultations = FreeConsultation::latest()->paginate(20);
        return view('admin.free-consultation.index',compact('freeConsultations'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "name" => "required",
                "phone" => "required",
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $freeConsultation = new FreeConsultation();
            $freeConsultation->name = $request->name;
            $freeConsultation->phone = $request->phone;
            $freeConsultation->save();

            return response()->json();
        }
        catch (Exception $e){
            return response()->json($e);
        }
    }
    public function destroy($id){
        $freeConsultation = FreeConsultation::find($id);
        $freeConsultation->delete();
        return back()->with('success','Delete Successfully.');
    }
}
