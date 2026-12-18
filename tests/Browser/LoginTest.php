<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('logs in a user', function () {
    visit('/login')
        ->fill('name', 'john')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password123')
        ->click('@login-button')
        ->assertPathIs('/');

    expect(Auth::check())->toBeTrue();

    expect(Auth::user())->toMatchArray([
        'name' => 'john',
        'email' => 'john@example.com'
    ]);
});


it('logs out a user', function () {
    $user = User::factory()->create();

    //$this->actingAs($user);

    visit('/')
        ->click('Log Out');

    //$this->assertGuest();
});






// declare(strict_types=1);

// namespace Tests\Feature;

// use App\Models\User;
// use Illuminate\Foundation\Testing\RefreshDatabase;
// use Tests\TestCase;

// class RegisterTest extends TestCase
// {
//     use RefreshDatabase;

//     /**
//      * A basic test example.
//      */
//     public function test_the_application_returns_a_successful_response(): void
//     {
//         $response = $this->get('/');

//         $response->assertOk();
//     }

//     public function test_authenticated_user_can_log_out(): void
//     {
//         $user = User::factory()->create();

//         $response = $this->actingAs($user)->post(route('logout'));

//         $response->assertRedirect('/');
//         $this->assertGuest();
//     }

//     public function test_guest_is_redirected_to_named_login_route(): void
//     {
//         $response = $this->post(route('logout'));

//         $response->assertRedirect(route('login'));
//     }
// }
