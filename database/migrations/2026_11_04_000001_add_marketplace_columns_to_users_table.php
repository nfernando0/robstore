<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('phone', 20)->nullable()->after('email');
            $table->enum('role', ['buyer', 'seller', 'admin'])->default('buyer')->after('password');
            $table->boolean('is_verified_seller')->default(false)->after('role');
            $table->enum('status', ['active', 'suspended'])->default('active')->after('is_verified_seller');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'phone', 'role', 'is_verified_seller', 'status']);
        });
    }
};
