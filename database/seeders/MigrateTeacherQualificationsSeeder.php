<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeacherDetail;
use App\Models\TeacherQualification;

// class MigrateTeacherQualificationsSeeder extends Seeder
// {
//     public function run()
//     {
//         $teachers = TeacherDetail::all();

//         foreach ($teachers as $teacher) {
//             // Ensure we always get arrays
//             $degrees = is_array($teacher->degrees)
//                 ? $teacher->degrees
//                 : explode(',', $teacher->degrees ?? '');

//             $academic_from_dates = is_array($teacher->academic_from_dates)
//                 ? $teacher->academic_from_dates
//                 : explode(',', $teacher->academic_from_dates ?? '');

//             $academic_to_dates = is_array($teacher->academic_to_dates)
//                 ? $teacher->academic_to_dates
//                 : explode(',', $teacher->academic_to_dates ?? '');

//             $institutions = is_array($teacher->institutions)
//                 ? $teacher->institutions
//                 : explode(',', $teacher->institutions ?? '');

//             $subjects = is_array($teacher->major_subjects)
//                 ? $teacher->major_subjects
//                 : explode(',', $teacher->major_subjects ?? '');

//             // Normalize array lengths
//             $count = max(
//                 count($degrees),
//                 count($academic_from_dates),
//                 count($academic_to_dates),
//                 count($institutions),
//                 count($subjects)
//             );

//             for ($i = 0; $i < $count; $i++) {
//                 TeacherQualification::create([
//                     'teacher_id'      => $teacher->id,
//                     'degrees'          => $degrees[$i] ?? null,
//                     'academic_from_dates'       => $academic_from_dates[$i] ?? null,
//                     'academic_to_dates'         => $academic_to_dates[$i] ?? null,
//                     'institutions'     => $institutions[$i] ?? null,
//                     'major_subjects'   => $subjects[$i] ?? null,
//                 ]);
//             }
//         }
//     }
// }
