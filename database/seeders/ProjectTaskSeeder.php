<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProjectTaskSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Website Redesign',
                'start_date' => '2024-01-01',
                'end_date' => '2024-06-30',
                'status' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mobile App Development',
                'start_date' => '2024-02-01',
                'end_date' => '2024-08-31',
                'status' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Database Migration',
                'start_date' => '2024-03-01',
                'end_date' => '2024-04-30',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($projects as $project) {
            DB::table('projects')->insert($project);
        }

        $project1 = DB::table('projects')->where('name', 'Website Redesign')->first();
        $project2 = DB::table('projects')->where('name', 'Mobile App Development')->first();
        $project3 = DB::table('projects')->where('name', 'Database Migration')->first();

        $tasks = [
            [
                'project_id' => $project1->id,
                'title' => 'Design Homepage',
                'description' => 'Create new homepage design with modern UI',
                'priority' => 3,
                'deadline' => '2024-02-15',
                'status' => 4,
                'created_at' => '2024-01-05 10:00:00',
                'updated_at' => '2024-02-10 15:30:00',
            ],
            [
                'project_id' => $project1->id,
                'title' => 'Implement Responsive Layout',
                'description' => 'Make website responsive for mobile and tablet',
                'priority' => 3,
                'deadline' => '2024-03-20',
                'status' => 2,
                'created_at' => '2024-02-01 09:00:00',
                'updated_at' => now(),
            ],
            [
                'project_id' => $project1->id,
                'title' => 'Setup Contact Form',
                'description' => 'Create and integrate contact form with email notification',
                'priority' => 2,
                'deadline' => '2024-04-10',
                'status' => 1,
                'created_at' => '2024-02-15 14:00:00',
                'updated_at' => now(),
            ],
            [
                'project_id' => $project1->id,
                'title' => 'SEO Optimization',
                'description' => 'Optimize website for search engines',
                'priority' => 2,
                'deadline' => '2024-01-15',
                'status' => 1,
                'created_at' => '2024-01-10 11:00:00',
                'updated_at' => now(),
            ],
            [
                'project_id' => $project2->id,
                'title' => 'Setup Project Structure',
                'description' => 'Initialize React Native project',
                'priority' => 3,
                'deadline' => '2024-02-10',
                'status' => 4,
                'created_at' => '2024-02-01 08:00:00',
                'updated_at' => '2024-02-08 16:00:00',
            ],
            [
                'project_id' => $project2->id,
                'title' => 'Design UI Components',
                'description' => 'Create reusable UI components',
                'priority' => 3,
                'deadline' => '2024-03-15',
                'status' => 3,
                'created_at' => '2024-02-10 10:00:00',
                'updated_at' => now(),
            ],
            [
                'project_id' => $project2->id,
                'title' => 'Implement Authentication',
                'description' => 'Add login and registration functionality',
                'priority' => 3,
                'deadline' => '2024-04-20',
                'status' => 2,
                'created_at' => '2024-03-01 09:00:00',
                'updated_at' => now(),
            ],
            [
                'project_id' => $project2->id,
                'title' => 'API Integration',
                'description' => 'Connect app with backend API',
                'priority' => 3,
                'deadline' => '2024-02-28',
                'status' => 1,
                'created_at' => '2024-02-15 13:00:00',
                'updated_at' => now(),
            ],
            [
                'project_id' => $project3->id,
                'title' => 'Analyze Current Database',
                'description' => 'Document current database structure',
                'priority' => 3,
                'deadline' => '2024-03-10',
                'status' => 1,
                'created_at' => '2024-03-01 08:00:00',
                'updated_at' => now(),
            ],
            [
                'project_id' => $project3->id,
                'title' => 'Design New Schema',
                'description' => 'Create new database schema',
                'priority' => 3,
                'deadline' => '2024-03-20',
                'status' => 1,
                'created_at' => '2024-03-01 08:30:00',
                'updated_at' => now(),
            ],
        ];

        foreach ($tasks as $task) {
            DB::table('tasks')->insert($task);
        }

        $this->command->info('✅ Sample data berhasil diinsert!');
        $this->command->info('📊 3 Projects dan 10 Tasks telah ditambahkan.');
    }
}
