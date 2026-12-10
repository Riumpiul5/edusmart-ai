<?php

namespace Tests\Feature;
use App\Models\User; 

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->actingAs($user)->followingRedirects()->get('/');
        $response->assertStatus(200);
    }
}
