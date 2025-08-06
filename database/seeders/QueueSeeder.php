<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Queue;

class QueueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample queue numbers
        $queueNumbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        
        foreach ($queueNumbers as $index => $number) {
            Queue::create([
                'number' => $number,
                'status' => $index === 0 ? 'current' : 'waiting', // First number is current
                'position' => $index + 1
            ]);
        }
    }
}
