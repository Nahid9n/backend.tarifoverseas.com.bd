<?php

namespace App\Http\Controllers\admin;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
{
    public function index(){
        $contacts = ContactMessage::latest()->paginate(20);
        return view('admin.contact-message.index',compact('contacts'));
    }
    public function store(Request $request){
        try {
            $validate = Validator::make($request->all(),[
                "name" => "required",
                "phone" => "required",
                "subject" => "required",
                "message" => "required",
            ]);
            if ($validate->fails()){
                return back()->with('error',$validate->messages());
            }
            $contact = new ContactMessage();
            $contact->name = $request->name;
            $contact->phone = $request->phone;
            $contact->subject = $request->subject;
            $contact->message = $request->message;
            $contact->save();

            return response()->json();
        }
        catch (Exception $e){
            return response()->json($e);
        }
    }
    public function destroy($id){
        $contact = ContactMessage::find($id);
        $contact->delete();
        return back()->with('success','Delete Successfully.');
    }
}
