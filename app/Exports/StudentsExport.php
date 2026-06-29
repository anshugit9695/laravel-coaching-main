<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Student::with([
            'courseData',
            'centreData'
        ])->get()->map(function ($student) {

            return [

                'Roll No' => 'SKIITM00' . str_pad($student->stu_id, 3, '0', STR_PAD_LEFT),

                'Registration No' => 'REG202500' . str_pad($student->stu_id, 3, '0', STR_PAD_LEFT),

                'Name' => $student->name,

                'Mobile' => $student->mobile,

                'Email' => $student->email,

                'Course' => $student->courseData->course_name ?? 'N/A',

                'Centre' => $student->centreData->name ?? 'N/A',

                'Status' => $student->status == 1
                    ? 'Active'
                    : 'Inactive',

            ];
        });
    }

    public function headings(): array
    {
        return [

            'Roll No',
            'Registration No',
            'Name',
            'Mobile',
            'Email',
            'Course',
            'Centre',
            'Status'

        ];
    }
}
