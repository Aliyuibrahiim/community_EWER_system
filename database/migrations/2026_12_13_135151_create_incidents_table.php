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
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('community_id')->constrained('communities')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->text('description');
            $table->string('location_detail');
            $table->dateTime('incident_datetime');
            $table->string('urgency_level', 20)->nullable();
            $table->string('verification_status', 40)->default('pending');
            $table->string('report_status', 30)->default('reported');
            $table->timestamps();

            $table->index(['verification_status', 'created_at']);
            $table->index(['report_status', 'urgency_level']);
            $table->index('incident_datetime');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
