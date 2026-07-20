<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable=['id','user_id','course','year','dob'];
    public function user(){
        return $this->belongsTo(User::class);
    }
}
