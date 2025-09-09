<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;

class ProjectTaskSeeder extends Seeder
{
    public function run(): void
    {
        // Buat project contoh
        $project = Project::create([
            'name' => 'Project Laravel',
            'description' => 'Proyek percobaan dengan Laravel',
            'user_id' => 1, // Admin dengan id=1
        ]);

        // Buat beberapa task untuk project itu
        Task::create([
            'title' => 'Setup Laravel',
            'description' => 'Instalasi Laravel di lokal',
            'status' => 'completed',
            'project_id' => $project->id,
            'user_id' => 2, // User satu
        ]);

        Task::create([
            'title' => 'Buat Migration',
            'description' => 'Bikin migrasi untuk users, projects, tasks',
            'status' => 'in_progress',
            'project_id' => $project->id,
            'user_id' => 3, // User dua
        ]);
    }
}
