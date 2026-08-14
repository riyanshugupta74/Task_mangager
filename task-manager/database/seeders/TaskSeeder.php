<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run()
    {
        Task::create([
            'title' => 'Complete Laravel Setup',
            'description' => 'Install Laravel, configure the database, and run migrations.',
            'status' => 'completed'
        ]);

        Task::create([
            'title' => 'Build CRUD Features',
            'description' => 'Implement Create, Read, Update, Delete for tasks.',
            'status' => 'completed'
        ]);

        Task::create([
            'title' => 'Design the UI',
            'description' => 'Create a clean, professional, beginner-friendly UI with Bootstrap.',
            'status' => 'pending'
        ]);
        
        Task::create([
            'title' => 'Review Code',
            'description' => 'Ensure all validations and relationships are correct.',
            'status' => 'pending'
        ]);
    }
}
