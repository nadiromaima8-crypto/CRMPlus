<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password');
            $table->string('avatar_path')->nullable()->after('role');
            $table->string('currency', 3)->default('USD')->after('avatar_path');
            $table->string('theme')->default('system')->after('currency');
            $table->boolean('email_notifications')->default(true)->after('theme');
            $table->boolean('push_notifications')->default(true)->after('email_notifications');
            $table->boolean('weekly_reports')->default(false)->after('push_notifications');
            $table->boolean('deal_updates')->default(true)->after('weekly_reports');
            $table->boolean('task_reminders')->default(true)->after('deal_updates');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'avatar_path',
                'currency',
                'theme',
                'email_notifications',
                'push_notifications',
                'weekly_reports',
                'deal_updates',
                'task_reminders',
            ]);
        });
    }
};
