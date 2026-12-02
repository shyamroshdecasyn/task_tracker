<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::firstOrCreate(
            ['name' => 'Laravel Learning Project'],
            ['description' => 'Tasks for learning Laravel']
        );

        $project->tasks()->firstOrCreate(
            ['title' => 'Create project dashboard'],
            ['description' => 'Build the first project page']
        );

        $project->tasks()->firstOrCreate(
            ['title' => 'Review task deadlines'],
            ['description' => 'Check tasks that have due dates']
        );
    }
}