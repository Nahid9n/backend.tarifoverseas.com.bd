<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    use HasFactory;
    public function faqCategory(){
        return $this->belongsTo(FaqCategory::class);
    }
    public function addedUser(){
        return $this->belongsTo(User::class,'add_user_id','id');
    }
    public function updatedUser(){
        return $this->belongsTo(User::class,'update_user_id','id');
    }
}
