<?php

namespace App\Http\Controllers\admin;

use App\Models\Career;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CareerController extends Controller
{
    public function index(){
        $careers = Career::get();
        return view('admin.career.index',compact('careers'));
    }
}
