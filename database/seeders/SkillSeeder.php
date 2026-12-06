<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'Frontend' => [
                ['HTML', 85],
                ['CSS', 80],
                ['Tailwind CSS', 75],
                ['JavaScript', 65],
            ],
            'Backend & Database' => [
                ['PHP', 70],
                ['Laravel', 60],
                ['MySQL', 70],
            ],
            'Tools' => [
                ['Git & GitHub', 65],
                ['VS Code', 85],
                ['XAMPP', 75],
            ],
        ];

        $order = 1;

        foreach ($skills as $category => $items) {
            foreach ($items as [$name, $level]) {
                Skill::firstOrCreate(
                    ['name' => $name, 'category' => $category],
                    ['level' => $level, 'sort_order' => $order]
                );
                $order++;
            }
        }
    }
}