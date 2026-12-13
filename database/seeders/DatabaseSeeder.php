<?php

namespace Database\Seeders;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Task::query()->exists()) {
            return;
        }

        $tasks = [
            ['Proposal Sistem Informasi', 'Analisis Sistem', 'Susun proposal analisis kebutuhan sistem.', '+5 days', 'Tinggi', 'Belum Dikerjakan'],
            ['Rangkuman Basis Data', 'Basis Data', 'Rangkuman normalisasi dan transaksi.', '+2 days', 'Sedang', 'Sedang Dikerjakan'],
            ['Presentasi UI/UX', 'Interaksi Manusia Komputer', 'Siapkan prototipe dan presentasi kelompok.', '+1 day', 'Tinggi', 'Belum Dikerjakan'],
            ['Laporan Statistik', 'Statistika', 'Lengkapi analisis deskriptif.', '+8 days', 'Rendah', 'Selesai'],
            ['Latihan Pemrograman Web', 'Pemrograman Web', 'Implementasikan validasi form.', '+3 days', 'Sedang', 'Belum Dikerjakan'],
            ['Tugas Jaringan Komputer', 'Jaringan Komputer', 'Buat ringkasan topologi jaringan.', '-1 day', 'Tinggi', 'Belum Dikerjakan'],
        ];

        foreach ($tasks as [$title, $course, $description, $due, $priority, $status]) {
            Task::create([
                'title' => $title,
                'course_name' => $course,
                'description' => $description,
                'assigned_date' => Carbon::parse('-3 days')->toDateString(),
                'deadline' => Carbon::parse($due)->toDateString(),
                'priority' => $priority,
                'status' => $status,
            ]);
        }
    }
}
