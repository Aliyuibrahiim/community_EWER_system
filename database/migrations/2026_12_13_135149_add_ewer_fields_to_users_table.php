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
            $table->string('phone', 20)->unique()->after('name');
            $table->foreignId('role_id')->after('password')->constrained('roles')->restrictOnDelete();
            $table->foreignId('community_id')->nullable()->after('role_id')->constrained('communities')->nullOnDelete();
            $table->string('agency')->nullable()->after('community_id');
            $table->string('status', 20)->default('active')->after('agency');

            $table->index(['role_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['community_id']);
            $table->dropIndex(['role_id', 'status']);
            $table->dropColumn(['phone', 'role_id', 'community_id', 'agency', 'status']);
        });
    }
};
