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
        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('report_date');
            $table->json('weather')->nullable();
            $table->json('workforce')->nullable();
            $table->json('activities')->nullable();
            $table->json('materials_in')->nullable();
            $table->json('equipments_used')->nullable();
            $table->json('problem_solution')->nullable(); // Pengganti photos

            $table->enum('status', ['Draft', 'Pending PM', 'Pending Inspector', 'Revisi PM', 'Revisi Inspector', 'Approved'])->default('Draft');
            $table->text('pm_notes')->nullable();
            $table->text('inspector_notes')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'report_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_reports');
    }
};
