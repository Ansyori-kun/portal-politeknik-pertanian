<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Program studi kampus (D3 & D4).
     */
    public function run(): void
    {
        foreach (PortalData::studyPrograms() as $index => $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                [
                    'name' => $program['name'],
                    'degree' => $program['level'],
                    'accreditation' => $program['accreditation'],
                    'duration_semesters' => (int) strtok($program['duration'], ' '),
                    'description' => $program['description'],
                    'image' => $program['image'],
                    'icon' => $program['icon'],
                    'is_featured' => $index < 3,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
