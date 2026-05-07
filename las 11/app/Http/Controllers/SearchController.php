<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\University;

class SearchController extends Controller
{
    // البحث عن الجامعة بالاسم
    public function searchUniversity(Request $request)
    {
        $query = $request->get('query');
        $university = University::where('name', 'LIKE', '%' . $query . '%')->first();
    
        if ($university) {
            // إعادة التوجيه إلى صفحة التفاصيل الخاصة بالجامعة
            return redirect()->route('university.show', $university->id);
        } else {
            return redirect()->route('index')->with('error', 'جامعة غير موجودة');
        }
    }
    

    // عرض تفاصيل الجامعة
    public function show($id)
    {
        $university = University::with('faculties.departments')->findOrFail($id);
        return view('topics-detail', compact('university'));
    }
    
// دالة البحث المتقدم
public function advancedSearch(Request $request)
{
    // بناء الاستعلام
    $universities = University::query(); // ابدأ مع استعلام الجامعات

    // إضافة شرط البحث باسم الجامعة
    if ($request->has('university') && $request->university != '') {
        $universities->where('universities.name', 'like', '%' . $request->university . '%');
    }

    // إضافة شرط البحث بالموقع
    if ($request->has('location') && $request->location != '') {
        $universities->where('universities.location', 'like', '%' . $request->location . '%');
    }

    // إضافة شرط البحث بنوع الجامعة
    if ($request->has('type') && $request->type != '') {
        $universities->where('universities.type', $request->type);
    }

    // إضافة شرط البحث بالتخصص
    if ($request->has('specialty') && $request->specialty != '') {
        $universities->join('faculties', 'universities.id', '=', 'faculties.university_id')
            ->join('departments', 'faculties.id', '=', 'departments.faculty_id')
            ->where('departments.name', 'like', '%' . $request->specialty . '%');
    }

    // تنفيذ الاستعلام وجلب النتائج
    $universities = $universities->get(); // احصل على البيانات

    // إرجاع النتيجة إلى العرض
    return view('search.results', compact('universities'));
}
public function autocomplete(Request $request)
{
    $keyword = $request->get('keyword');

    if (!$keyword || strlen($keyword) < 2) {
        return response()->json([]);
    }

    $universities = University::where('name', 'LIKE', '%' . $keyword . '%')
        ->select('id', 'name')
        ->limit(10)
        ->get();

    return response()->json($universities);
}

}