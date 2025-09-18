<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable=['name' , 'address' , 'age' , 'salary' , 'gender'];

    public function students(){
        return $this->hasMany(Student::class);
    }
}
