<?php

namespace Database\Seeders;

use App\Models\ReadingProgress;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReadingProgressSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'siswa')->get();

        foreach ($students as $student) {
            // Bab 1 & 2 Kelas 10
            ReadingProgress::firstOrCreate(
                ['user_id' => $student->id, 'kelas' => 10, 'bab' => 1],
                ['is_completed' => true, 'last_read_at' => now()->subDays(3)]
            );
            ReadingProgress::firstOrCreate(
                ['user_id' => $student->id, 'kelas' => 10, 'bab' => 2],
                ['is_completed' => true, 'last_read_at' => now()->subDays(1)]
            );

            // Jika kelas 11, beri Bab 1 Kelas 11
            if ($student->fase_kelas == '11') {
                ReadingProgress::firstOrCreate(
                    ['user_id' => $student->id, 'kelas' => 11, 'bab' => 1],
                    ['is_completed' => true, 'last_read_at' => now()->subHours(6)]
                );
            }
        }
    }
}
