<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_number', 100)->unique();
            $table->string('name');
            $table->string('work_package');
            $table->string('project_owner');
            $table->string('project_owner_logo')->nullable();
            $table->string('construction_management');
            $table->string('construction_management_logo')->nullable();
            $table->string('main_contractor');
            $table->string('main_contractor_logo')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['Active', 'Completed'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
