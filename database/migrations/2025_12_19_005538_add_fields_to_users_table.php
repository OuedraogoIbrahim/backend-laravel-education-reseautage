<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->unique()->after('email');
            $table->enum('role', ['admin', 'formateur', 'structure', 'apprenant'])->default('apprenant')->after('password');
            $table->string('profile_photo')->nullable()->after('role');
            $table->text('bio')->nullable()->after('profile_photo');
            $table->string('address')->nullable()->after('bio');
            $table->string('city')->nullable()->after('address');
            $table->boolean('is_active')->default(true)->after('city');
            $table->boolean('is_verified')->default(false)->after('is_active');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'role',
                'profile_photo',
                'bio',
                'address',
                'city',
                'is_active',
                'is_verified'
            ]);
            $table->dropSoftDeletes();
        });
    }
};
