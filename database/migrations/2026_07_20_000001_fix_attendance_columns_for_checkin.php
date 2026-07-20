<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// CheckinController/QRScanController menulis parent_id, late_reason, is_verified dan
// nilai status 'present'/'late'/'late_checkout' — tetapi migration asal hanya ada
// enum('checkin','checkout','absent') tanpa kolum-kolum tersebut (kolum ini pernah
// ditambah manual melalui HeidiSQL pada DB MySQL asal, jadi migration tidak sync).
// Migration ini menyamakan schema; setiap langkah diguard supaya selamat pada
// kedua-dua DB (MySQL sedia ada mahupun fresh install SQLite).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            if (!Schema::hasColumn('attendance', 'parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('child_id');
            }
            if (!Schema::hasColumn('attendance', 'late_reason')) {
                $table->text('late_reason')->nullable()->after('confirmed_at');
            }
            if (!Schema::hasColumn('attendance', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('pickup_by');
            }
        });

        // enum('checkin','checkout','absent') -> varchar(50) supaya status
        // 'present', 'late', 'late_checkout' boleh disimpan.
        Schema::table('attendance', function (Blueprint $table) {
            $table->string('status', 50)->default('absent')->change();
        });

        // Data cleanup: buang row timer tidak sah yang tersimpan dari field CSRF.
        if (Schema::hasTable('timer_settings')) {
            DB::table('timer_settings')->where('day_name', '_token')->delete();
        }
    }

    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            if (Schema::hasColumn('attendance', 'parent_id')) {
                $table->dropColumn('parent_id');
            }
            if (Schema::hasColumn('attendance', 'late_reason')) {
                $table->dropColumn('late_reason');
            }
            if (Schema::hasColumn('attendance', 'is_verified')) {
                $table->dropColumn('is_verified');
            }
        });
    }
};
