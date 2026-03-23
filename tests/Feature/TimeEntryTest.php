<?php

declare(strict_types=1);

use App\Models\User;
use Infrastructure\Persistence\Models\ProjectModel;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->user = User::factory()->create();
    $this->user->assignRole('collaborator');
    $this->token = auth('api')->login($this->user);
    $this->project = ProjectModel::create(['name' => 'Test', 'client' => 'Client', 'status' => 'active']);
});

test('can log time entry', function () {
    $response = $this->withToken($this->token)->postJson('/api/v1/time-entries', [
        'project_id' => $this->project->id, 'hours' => 2.5, 'date' => now()->format('Y-m-d'),
    ]);
    $response->assertStatus(201)->assertJsonPath('data.hours', 2.5);
});

test('rejects exceeding daily limit', function () {
    $this->withToken($this->token)->postJson('/api/v1/time-entries', [
        'project_id' => $this->project->id, 'hours' => 10, 'date' => now()->format('Y-m-d'),
    ]);
    $response = $this->withToken($this->token)->postJson('/api/v1/time-entries', [
        'project_id' => $this->project->id, 'hours' => 4, 'date' => now()->format('Y-m-d'),
    ]);
    $response->assertStatus(422);
});

test('manager can approve entry', function () {
    $manager = User::factory()->create();
    $manager->assignRole('manager');
    $managerToken = auth('api')->login($manager);

    $create = $this->withToken($this->token)->postJson('/api/v1/time-entries', [
        'project_id' => $this->project->id, 'hours' => 1, 'date' => now()->format('Y-m-d'),
    ]);
    $id = $create->json('data.id');

    $response = $this->withToken($managerToken)->patchJson("/api/v1/time-entries/{$id}/approve");
    $response->assertOk()->assertJsonPath('data.approval_status', 'approved');
});
