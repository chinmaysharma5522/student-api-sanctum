<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    private function authenticatedUser()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test_token')->plainTextToken;
        return [$user, $token];
    }

    public function test_authenticated_user_can_create_student()
    {
        [$user, $token] = $this->authenticatedUser();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/students', [
            'name'   => 'Aarav Shah',
            'email'  => 'aarav@test.com',
            'course' => 'Laravel',
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'Aarav Shah']);
    }

    public function test_unauthenticated_user_cannot_access_students()
    {
        $response = $this->getJson('/api/students');
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_get_their_students()
    {
        [$user, $token] = $this->authenticatedUser();

        Student::factory()->create([
            'user_id' => $user->id,
            'name'    => 'Priya Patel',
            'email'   => 'priya@test.com',
            'course'  => 'PHP',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/students');

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Priya Patel']);
    }

    public function test_student_creation_requires_name()
    {
        [$user, $token] = $this->authenticatedUser();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/students', [
            'email'  => 'test@test.com',
            'course' => 'Laravel',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name']);
    }
}