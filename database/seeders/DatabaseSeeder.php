<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'developer'] as $role) {
            Role::findOrCreate($role, 'api');
        }

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@platform.test', 'password' => Hash::make('password')]);
        $admin->assignRole('admin');

        $manager = User::create(['name' => 'Laura Manager', 'email' => 'manager@platform.test', 'password' => Hash::make('password')]);
        $manager->assignRole('manager');

        $dev1 = User::create(['name' => 'Carlos Dev', 'email' => 'dev@platform.test', 'password' => Hash::make('password')]);
        $dev1->assignRole('developer');

        $dev2 = User::create(['name' => 'Ana Dev', 'email' => 'ana@platform.test', 'password' => Hash::make('password')]);
        $dev2->assignRole('developer');

        // Projects
        $proj1 = DB::table('projects')->insertGetId([
            'name' => 'E-Commerce Redesign', 'client' => 'TechCorp Madrid',
            'status' => 'active', 'budget_cents' => 5000000, 'hourly_rate_cents' => 7500,
            'deadline' => now()->addMonths(2), 'description' => 'Rediseño completo del e-commerce',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $proj2 = DB::table('projects')->insertGetId([
            'name' => 'API Microservices', 'client' => 'FinBank Barcelona',
            'status' => 'active', 'budget_cents' => 8000000, 'hourly_rate_cents' => 9000,
            'deadline' => now()->addMonths(4), 'description' => 'Migración a microservicios',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Members (no timestamps in this table)
        DB::table('project_members')->insert([
            ['project_id' => $proj1, 'user_id' => $manager->id, 'role' => 'manager'],
            ['project_id' => $proj1, 'user_id' => $dev1->id, 'role' => 'developer'],
            ['project_id' => $proj2, 'user_id' => $manager->id, 'role' => 'manager'],
            ['project_id' => $proj2, 'user_id' => $dev2->id, 'role' => 'developer'],
        ]);

        // Tasks
        $task1 = DB::table('tasks')->insertGetId([
            'project_id' => $proj1, 'title' => 'Diseñar wireframes', 'status' => 'completed',
            'priority' => 'high', 'assignee_id' => $dev1->id, 'parent_task_id' => null,
            'description' => 'Wireframes para todas las páginas principales',
            'due_date' => now()->addDays(7), 'estimated_minutes' => 480,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('tasks')->insert([
            ['project_id' => $proj1, 'title' => 'Implementar carrito', 'status' => 'in_progress', 'priority' => 'high', 'assignee_id' => $dev1->id, 'parent_task_id' => null, 'description' => 'Shopping cart con Redis', 'due_date' => now()->addDays(14), 'estimated_minutes' => 960, 'created_at' => now(), 'updated_at' => now()],
            ['project_id' => $proj1, 'title' => 'Subtarea: UI del carrito', 'status' => 'pending', 'priority' => 'medium', 'assignee_id' => $dev1->id, 'parent_task_id' => $task1, 'description' => null, 'due_date' => now()->addDays(10), 'estimated_minutes' => 240, 'created_at' => now(), 'updated_at' => now()],
            ['project_id' => $proj2, 'title' => 'Setup Kubernetes', 'status' => 'in_progress', 'priority' => 'critical', 'assignee_id' => $dev2->id, 'parent_task_id' => null, 'description' => 'Configurar cluster K8s', 'due_date' => now()->addDays(5), 'estimated_minutes' => 1200, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Time Entries
        DB::table('time_entries')->insert([
            ['user_id' => $dev1->id, 'project_id' => $proj1, 'task_id' => $task1, 'minutes' => 120, 'date' => now()->subDays(2)->toDateString(), 'approval_status' => 'approved', 'description' => 'Wireframes homepage y producto', 'approved_by' => $manager->id, 'timezone' => 'Europe/Madrid', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $dev1->id, 'project_id' => $proj1, 'task_id' => $task1, 'minutes' => 180, 'date' => now()->subDays(1)->toDateString(), 'approval_status' => 'pending', 'description' => 'Wireframes checkout y perfil', 'approved_by' => null, 'timezone' => 'Europe/Madrid', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
