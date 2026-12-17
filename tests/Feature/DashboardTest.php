<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    config()->set('features.dashboard', true);

    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    config()->set('features.dashboard', true);
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('the disabled dashboard is hidden even from authenticated users', function () {
    $this->actingAs(User::factory()->make());

    $response = $this->get('/dashboard');

    $response->assertNotFound();
});
