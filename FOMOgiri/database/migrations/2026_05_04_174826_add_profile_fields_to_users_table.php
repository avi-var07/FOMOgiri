<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->nullable()->after('name');
            $table->text('bio')->nullable()->after('username');
            $table->string('profile_picture')->nullable()->after('bio');
            $table->string('location')->nullable()->after('profile_picture');
            $table->decimal('latitude', 10, 7)->nullable()->after('location');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->boolean('is_admin')->default(false)->after('longitude');
            $table->boolean('is_blocked')->default(false)->after('is_admin');
            $table->timestamp('last_seen_at')->nullable()->after('is_blocked');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'bio', 'profile_picture', 'location', 'latitude', 'longitude', 'is_admin', 'is_blocked', 'last_seen_at']);
        });
    }
};
