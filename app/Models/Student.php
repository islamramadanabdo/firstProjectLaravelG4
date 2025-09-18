<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = "students";

    protected $fillable = ['name' , 'address' , 'age' , 'gender' , 'doctor_id'];


    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }
}
