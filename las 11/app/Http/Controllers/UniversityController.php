<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\University;
use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use App\Models\UniversityRepresentative;
use App\Http\Requests\UniversityRequest;
use App\Models\Student;
use App\Notifications\NewDepartmentAdded;
use Illuminate\Support\Facades\Auth;

class UniversityController extends Controller
{
    public function index()
    {
        $universities = University::with('faculties.departments')->get();
        return view('index', compact('universities'));
    }

    public function showMap()
    {
        $universities = University::all();
        return view('map', compact('universities'));
    }

    public function show($id)
    {
        $university = University::with('faculties.departments')->findOrFail($id);
        return view('topics-detail', compact('university'));
    }

    public function showForm()
    {
        $university = University::find(1);
        return view('topics-detail', compact('university'));
    }

    public function saveUniversityInfo(Request $request): RedirectResponse
    {
        $validated = $this->validateUniversityRequest($request);

        /** @var UniversityRepresentative $representative */
        $representative = auth('representative')->user();

        if (!($representative instanceof UniversityRepresentative)) {
            abort(500, 'الممثل ليس كائنًا صالحًا. تأكد من إعدادات auth.');
        }

        $university = new University($validated);

        if ($request->hasFile('logo')) {
            $university->logo = $request->file('logo')->store('logos', 'public');
        }

        $university->save();

        $this->syncFacultiesAndDepartments($university, $request->faculties);

        $representative->university_id = $university->id;
        $representative->save();

        return redirect()->route('representative.dashboard')->with('success', 'تم حفظ معلومات الجامعة وربطها بك بنجاح.');
    }

    public function edit($id)
    {
        $university = University::with('faculties.departments')->findOrFail($id);
        return view('university_form', compact('university'));
    }

    // ✅ هذه هي دالة الحذف التي أضفتها
    public function destroy(University $university)
{
    $representative = Auth::guard('representative')->user();

    // تأكد أن هذا الممثل يملك الجامعة
    if ($university->id !== $representative->university_id) {
        abort(403, 'غير مصرح لك بحذف هذه الجامعة.');
    }

    // حذف جميع الكليات والتخصصات التابعة للجامعة
    foreach ($university->faculties as $faculty) {
        $faculty->departments()->delete(); // حذف التخصصات
        $faculty->delete(); // حذف الكلية
    }

    // حذف الجامعة نفسها
    $university->delete();

    return redirect()->route('home')->with('success', 'تم حذف الجامعة بنجاح.');
}


    private function validateUniversityRequest(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'whatsapp' => 'nullable|string',
            'facebook' => 'nullable|string',
            'instagram' => 'nullable|string',
            'website' => 'nullable|string|url',
            'faculties' => 'nullable|array',
            'faculties.*.name' => 'required|string|max:255',
            'faculties.*.departments' => 'nullable|array',
            'faculties.*.departments.*.name' => 'required|string|max:255',
            'faculties.*.departments.*.description' => 'nullable|string',
            'faculties.*.departments.*.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
    }

    public function deleteFaculty($facultyId)
    {
        $faculty = Faculty::findOrFail($facultyId);
        $representative = Auth::guard('representative')->user();
    
        // تحقق من أن الممثل يملك الجامعة
        if ($faculty->university_id !== $representative->university_id) {
            abort(403, 'غير مصرح لك بحذف هذه الكلية.');
        }
    
        // حذف جميع التخصصات المرتبطة بالكلية
        $faculty->departments()->delete();
    
        // حذف الكلية
        $faculty->delete();
    
        return redirect()->route('topics-detail', $faculty->university_id)->with('success', 'تم حذف الكلية بنجاح.');
    }
    public function deleteDepartment($id)
{
    $department = Department::findOrFail($id);
    $representative = Auth::guard('representative')->user();

    // تحقق من أن الممثل يملك الجامعة
    if ($department->faculty->university_id !== $representative->university_id) {
        abort(403, 'غير مصرح لك بحذف هذا التخصص.');
    }

    // حذف التخصص
    $department->delete();

    return redirect()->route('topics-detail', $department->faculty->university_id)->with('success', 'تم حذف التخصص بنجاح.');
}

    


   public function update(UniversityRequest $request, $id)
{
    $validated = $request->validated();

    $university = University::findOrFail($id);
    $university->fill($validated);

    if ($request->hasFile('logo')) {
        $university->logo = $request->file('logo')->store('logos', 'public');
    }

    $university->save();

    // ممكن حذف القديم إذا أردت ذلك
    $university->faculties()->each(function ($faculty) {
        $faculty->departments()->delete();
        $faculty->delete();
    });

    $updatedFacultiesAndDepartments = $this->syncFacultiesAndDepartments($university, $request->faculties);

// نحمل علاقة الجامعة
foreach ($updatedFacultiesAndDepartments as $item) {
    $item['faculty']->load('university');
}

    // إشعار واحد لكل طالب
    $students = Student::all();
    foreach ($students as $student) {
        $student->notify(new NewDepartmentAdded($updatedFacultiesAndDepartments));
    }

    return redirect()->route('topics-detail', $university->id)->with('success', 'تم تحديث البيانات بنجاح.');
}
private function syncFacultiesAndDepartments(University $university, $facultiesData)
{
    if (!$facultiesData) return [];

    $result = [];

    foreach ($facultiesData as $facultyData) {
        if (empty($facultyData['name'])) continue;

        $faculty = $university->faculties()->updateOrCreate(
            ['name' => $facultyData['name']],
            ['name' => $facultyData['name']]
        );

        if (!empty($facultyData['departments'])) {
            foreach ($facultyData['departments'] as $departmentData) {
                if (empty($departmentData['name'])) continue;

                $department = $faculty->departments()->updateOrCreate(
                    ['name' => $departmentData['name']],
                    [
                        'name' => $departmentData['name'],
                        'description' => $departmentData['description'] ?? null,
                    ]
                );

                if (isset($departmentData['logo']) && $departmentData['logo']) {
                    $department->logo = $departmentData['logo']->store('department_logos', 'public');
                    $department->save();
                }

                $result[] = [
                    'faculty' => $faculty,
                    'department' => $department
                ];
            }
        }
    }

    return $result;
}

}