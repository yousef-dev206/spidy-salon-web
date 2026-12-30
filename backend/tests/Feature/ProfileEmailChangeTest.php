<?php

use App\Models\User;
use App\Notifications\VerifyChangedEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

test('a profile email change is pending until its signed verification link is used', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'old@example.com',
        'phone' => '0123456789',
    ]);

    $this->actingAs($user, 'sanctum')
        ->putJson('/api/profile', ['email' => 'new@example.com'])
        ->assertOk()
        ->assertJsonPath('email_verification_required', true)
        ->assertJsonPath('pending_email', 'new@example.com');

    expect($user->fresh()->email)->toBe('old@example.com')
        ->and($user->fresh()->pending_email)->toBe('new@example.com');

    Notification::assertSentOnDemand(VerifyChangedEmail::class);

    $url = URL::temporarySignedRoute(
        'email.change.verify',
        now()->addMinutes(5),
        ['user' => $user->id, 'hash' => sha1('new@example.com')],
    );

    $this->get($url)
        ->assertOk()
        ->assertJsonPath('email', 'new@example.com');

    expect($user->fresh()->email)->toBe('new@example.com')
        ->and($user->fresh()->pending_email)->toBeNull()
        ->and($user->fresh()->email_verified_at)->not->toBeNull();
});
