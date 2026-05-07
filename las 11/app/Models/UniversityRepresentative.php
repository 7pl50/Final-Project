<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UniversityRepresentative extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'university_id',
        'is_active',
        'is_rejected', 
        'document_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    // accessor لعرض الاسم الكامل
    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    public function university()
{
    return $this->belongsTo(University::class);
}



}
