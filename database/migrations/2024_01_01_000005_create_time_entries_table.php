<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('time_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('task_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('minutes');
            $table->date('date');
            $table->string('approval_status', 20)->default('pending');
            $table->text('description')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->string('timezone', 50)->default('Europe/Madrid');
            $table->timestamps();
            $table->index(['user_id', 'date']); $table->index(['project_id', 'approval_status']); $table->index('date');
        });
    }
    public function down(): void { Schema::dropIfExists('time_entries'); }
};
