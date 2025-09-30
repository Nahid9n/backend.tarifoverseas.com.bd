<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visa extends Model
{
    use HasFactory;
    public function visaType(){
        return $this->belongsTo(VisaType::class);
    }
    public function addedUser(){
        return $this->belongsTo(User::class,'add_user_id','id');
    }
    public function updatedUser(){
        return $this->belongsTo(User::class,'update_user_id','id');
    }

}
