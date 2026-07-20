<?php

namespace Database\Seeders;

use App\Models\Child;
use App\Models\Classroom;
use App\Models\ParentModel;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data supaya app boleh terus digunakan selepas fresh install.
 *
 * Akaun:
 *   Admin  : admin@kidstrack.test  / password  (login sebagai Admin)
 *   Parent : parent@kidstrack.test / password  (login sebagai Parent)
 *
 * Jalankan: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- ADMIN ----------
        $admin = User::updateOrCreate(
            ['email' => 'admin@kidstrack.test'],
            [
                'name' => 'Admin KidsTrack',
                'password' => Hash::make('password'),
                'phone_number' => '0111111111',
                'address' => 'Pejabat KidsTrack',
                'role' => 'admin',
            ]
        );
        $admin->forceFill(['email_verified_at' => now()])->save();

        // ---------- TEACHER & CLASSROOM ----------
        $teacher = Teacher::updateOrCreate(
            ['email' => 'aina@kidstrack.test'],
            [
                'name' => 'Cikgu Aina',
                'position' => 'Guru Kelas',
                'age' => 29,
                'phone' => '0122222222',
                'address' => 'Kuala Lumpur',
                'status' => 'active',
                'join_date' => '2025-01-02',
            ]
        );

        $classroom = Classroom::updateOrCreate(
            ['code' => 'BST'],
            [
                'name' => 'Kelas Bestari',
                'age_group' => '4-6 tahun',
                'min_age' => 4,
                'max_age' => 6,
                'capacity' => 20,
                'teacher_id' => $teacher->id,
                'start_time' => '07:30:00',
                'end_time' => '17:30:00',
                'status' => 'active',
                'color' => '#4f46e5',
            ]
        );

        if (! $teacher->classroom_id) {
            $teacher->forceFill(['classroom_id' => $classroom->id])->save();
        }

        // ---------- PARENT (user + profil) ----------
        $parentUser = User::updateOrCreate(
            ['email' => 'parent@kidstrack.test'],
            [
                'name' => 'Ahmad bin Abu',
                'password' => Hash::make('password'),
                'phone_number' => '0133333333',
                'address' => 'No 1, Jalan Mawar, KL',
                'role' => 'parent',
            ]
        );
        $parentUser->forceFill(['email_verified_at' => now()])->save();

        $parent = ParentModel::updateOrCreate(
            ['user_id' => $parentUser->id],
            [
                'name' => 'Ahmad bin Abu',
                'age' => '35',
                'phone' => '0133333333',
                'address' => 'No 1, Jalan Mawar, KL',
            ]
        );

        // ---------- CHILDREN ----------
        Child::updateOrCreate(
            ['ic_number' => '210101-14-0001'],
            [
                'name' => 'Aisyah binti Ahmad',
                'age' => 5,
                'dob' => '2021-01-01',
                'address' => 'No 1, Jalan Mawar, KL',
                'classroom_id' => $classroom->id,
                'parent_id' => $parent->id,
                'is_active' => true,
                'enrollment_date' => '2025-01-06',
                'qr_code' => 'KIDS-DEMO-0001',
            ]
        );

        Child::updateOrCreate(
            ['ic_number' => '220202-14-0002'],
            [
                'name' => 'Adam bin Ahmad',
                'age' => 4,
                'dob' => '2022-02-02',
                'address' => 'No 1, Jalan Mawar, KL',
                'classroom_id' => $classroom->id,
                'parent_id' => $parent->id,
                'is_active' => true,
                'enrollment_date' => '2025-01-06',
                'qr_code' => 'KIDS-DEMO-0002',
            ]
        );
    }
}
