<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('status', 20)->default('pending');
            $table->string('priority', 10)->default('medium');
            $table->foreignId('assignee_id')->nullable()->constrained('users');
            $table->foreignId('parent_task_id')->nullable()->constrained('tasks')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->timestamp('due_date')->nullable();
            $table->integer('estimated_minutes')->nullable();
            $table->timestamps();
            $table->index(['project_id', 'status']); $table->index('assignee_id'); $table->index('parent_task_id');
        });
    }
    public function down(): void { Schema::dropIfExists('tasks'); }
};
