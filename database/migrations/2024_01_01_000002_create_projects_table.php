<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('projects', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('client');
            $table->string('status', 20)->default('planning');
            $table->integer('budget_cents')->default(0);
            $table->integer('hourly_rate_cents')->nullable();
            $table->timestamp('deadline')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('status'); $table->index('client');
        });
    }
    public function down(): void { Schema::dropIfExists('projects'); }
};
