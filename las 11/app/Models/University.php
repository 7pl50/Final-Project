<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'location',
        'latitude',
        'longitude',
        'description',
        'whatsapp',
        'facebook',
        'instagram',
        'logo',
        'website',
    ];

    // جامعة تحتوي على عدة كليات
    public function faculties()
    {
        return $this->hasMany(Faculty::class);
    }

    public function representative()
{
    return $this->hasOne(UniversityRepresentative::class);
}


}