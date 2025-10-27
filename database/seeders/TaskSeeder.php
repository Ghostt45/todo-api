<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::truncate();

        Task::create([
            'title' => 'Название 1',
            'description' => 'Описание 1',
            'status' => 'in-progress',
        ]);

        Task::create([
            'title' => 'Название 2',
            'description' => 'Описание 2',
            'status' => 'pending',
        ]);

        Task::create([
            'title' => 'Название 3',
            'description' => 'Описание 3',
            'status' => 'completed',
        ]);
    }
}
