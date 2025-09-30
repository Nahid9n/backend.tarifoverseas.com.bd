<?php

namespace App\Http\Controllers\admin;

use App\Models\VisaImigrationInstruction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Exception;

class VisaImigrationInstructionController extends Controller
{
    public function index(){
        $visaImigrations = VisaImigrationInstruction::latest()->get();
        return view('admin.visa_imigration_instruction.index',compact('visaImigrations'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "title" => "required",
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $visaImigration = new VisaImigrationInstruction();
            $visaImigration->title = $request->title;
            $visaImigration->details = $request->details;
            $visaImigration->serial = $request->serial;
            $visaImigration->color = $request->color;
            $visaImigration->status = $request->status;
            $visaImigration->save();
            return back()->with('success','Save Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function update(Request $request,$id){
        try {
            $validate = Validator::make($request->all(),[
                "title" => "required",
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $visaImigration = VisaImigrationInstruction::find($id);
            $visaImigration->title = $request->title;
            $visaImigration->details = $request->details;
            $visaImigration->serial = $request->serial;
            $visaImigration->color = $request->color;
            $visaImigration->status = $request->status;
            $visaImigration->save();
            return back()->with('success','Update Successfully.');
        }
        catch (Exception $e){
            return back()->with('error',$e->getMessage());
        }
    }
    public function destroy($id){
        $visaImigration = VisaImigrationInstruction::find($id);
        $visaImigration->delete();
        return back()->with('success','Delete Successfully.');
    }
}
