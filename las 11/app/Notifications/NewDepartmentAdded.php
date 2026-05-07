<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class NewDepartmentAdded extends Notification
{
    protected $faculties; // مجموعة الكليات مع الأقسام

    public function __construct($faculties)
    {
        $this->faculties = collect($faculties);
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $facultiesList = $this->faculties->map(function ($facultyData) {
            $facultyName = $facultyData['faculty']->name ?? 'كلية غير معروفة';
            $departments = $facultyData['departments'] ?? [];

            $departmentsCollection = collect($departments);
            $departmentsNames = $departmentsCollection->pluck('name')->join(', ');

            return "{$facultyName}: {$departmentsNames}";
        })->join(' | ');

        // نحاول نأخذ الجامعة من أول كلية
        $firstFaculty = $this->faculties->first()['faculty'] ?? null;
        $university = $firstFaculty ? $firstFaculty->university : null;

        return [
            'title' => 'تمت إضافة أقسام جديدة!',
            'body' => 'تمت إضافة كليات جديدة في : ' . ($university->name ?? 'غير معروفة') . '. التفاصيل: ' . $facultiesList,
            'university_id' => $university->id ?? null,
            'university_name' => $university->name ?? 'غير معروفة',
            'university_logo' => $university->logo ?? 'default-logo.png',

            'departments' => $this->faculties->flatMap(function ($facultyData) {
                $facultyName = $facultyData['faculty']->name ?? 'كلية غير معروفة';
                return collect($facultyData['departments'] ?? [])->map(function ($dept) use ($facultyName) {
                    return [
                        'faculty' => $facultyName,
                        'department_name' => $dept['name'] ?? 'غير معروف',
                    ];
                });
            })->values()->toArray(),
        ];
    }
}