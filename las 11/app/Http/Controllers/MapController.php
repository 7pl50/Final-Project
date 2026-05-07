<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\University;

class MapController extends Controller
{
    public function showMap()
    {
        // تأكد من جلب id مع البيانات
        $universities = University::select('id', 'name', 'latitude', 'longitude')->get();
        return view('map', compact('universities'));
    }
}
