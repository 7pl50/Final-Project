<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'logo', 'faculty_id'];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

public function university()
{
    return $this->faculty->university;
}

   

}

