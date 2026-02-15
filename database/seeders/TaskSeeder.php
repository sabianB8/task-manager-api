<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use Carbon\Carbon;

class TaskSeeder extends Seeder
{
    public function run()
    {
        $tasks = [
            [
                'title' => 'Купить еды',
                'description' => 'Яйца, колбаска, молоко',
            ],
            [
                'title' => 'Посмотреть новости',
                'description' => '15 минут, не больше',
            ],
            [
                'title' => 'Позвонить по поводу машины',
                'description' => 'Акум или генератор?',
            ]
        ];
        
        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}