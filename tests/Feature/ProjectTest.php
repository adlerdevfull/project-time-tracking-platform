<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->user = User::factory()->create();
    $this->user->assignRole('admin');
    $this->token = auth('api')->login($this->user);
});

test('can create project', function () {
    $response = $this->withToken($this->token)->postJson('/api/v1/projects', [
        'name' => 'New Project', 'client' => 'Acme Corp',
        'budget_cents' => 500000, 'hourly_rate_cents' => 5000,
    ]);
    $response->assertStatus(201)->assertJsonPath('data.name', 'New Project');
});

test('can list projects', function () {
    $this->withToken($this->token)->postJson('/api/v1/projects', ['name' => 'P1', 'client' => 'C1']);
    $response = $this->withToken($this->token)->getJson('/api/v1/projects');
    $response->assertOk()->assertJsonStructure(['data', 'meta']);
});

test('can transition project status', function () {
    $create = $this->withToken($this->token)->postJson('/api/v1/projects', ['name' => 'P', 'client' => 'C']);
    $id = $create->json('data.id');
    $response = $this->withToken($this->token)->patchJson("/api/v1/projects/{$id}/transition", ['status' => 'active']);
    $response->assertOk()->assertJsonPath('data.status', 'active');
});
