<?php

use App\Models\User;

test('a client can access client dashboard', function () {
    $user = User::factory()->create(['user_type' => 'client']);

    $response = $this->actingAs($user)->get('/client/dashboard');

    $response->assertStatus(200);
});

test('a client cannot access accountant dashboard', function () {
    $user = User::factory()->create(['user_type' => 'client']);

    $response = $this->actingAs($user)->get('/accountant/dashboard');

    $response->assertStatus(403);
});

test('an accountant can access accountant dashboard', function () {
    $user = User::factory()->create(['user_type' => 'accountant']);

    $response = $this->actingAs($user)->get('/accountant/dashboard');

    $response->assertStatus(200);
});

test('an accountant cannot access client dashboard', function () {
    $user = User::factory()->create(['user_type' => 'accountant']);

    $response = $this->actingAs($user)->get('/client/dashboard');

    $response->assertStatus(403);
});

test('guest is redirected to login', function () {
    $this->get('/client/dashboard')->assertRedirect('/login');
    $this->get('/accountant/dashboard')->assertRedirect('/login');
});
