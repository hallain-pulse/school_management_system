<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeacherDetail;
use App\Models\ExperienceDetail;

class MigrateTeacherExperienceSeeder extends Seeder
{
    public function run()
    {
        // Fetch all teachers
        $teachers = TeacherDetail::all();

        foreach ($teachers as $teacher) {
            // Ensure we always get arrays
            $organizations = is_array($teacher->organizations)
                ? $teacher->organizations
                : explode(',', $teacher->organizations ?? '');

            $titles = is_array($teacher->titles)
                ? $teacher->titles
                : explode(',', $teacher->titles ?? '');

            $experience_from_dates = is_array($teacher->experience_from_dates)
                ? $teacher->experience_from_dates
                : explode(',', $teacher->experience_from_dates ?? '');

            $experience_to_dates = is_array($teacher->experience_to_dates)
                ? $teacher->experience_to_dates
                : explode(',', $teacher->experience_to_dates ?? '');

            $certificates = is_array($teacher->certificates)
                ? $teacher->certificates
                : explode(',', $teacher->certificates ?? '');

            // Normalize array lengths
            $count = max(
                count($organizations),
                count($titles),
                count($experience_from_dates),
                count($experience_to_dates),
                count($certificates)
            );

            // Insert each experience as a separate record
            for ($i = 0; $i < $count; $i++) {
                ExperienceDetail::create([
                    'teacher_id'      => $teacher->id,
                    'organizations'   => $organizations[$i] ?? null,
                    'titles'          => $titles[$i] ?? null,
                    'experience_from_dates' => $experience_from_dates[$i] ?? null,
                    'experience_to_dates'   => $experience_to_dates[$i] ?? null,
                    'certificates'    => $certificates[$i] ?? null,
                ]);
            }
        }
    }
}
