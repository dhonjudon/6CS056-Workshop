<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_logout(): void
    {
        foreach (['courses', 'students'] as $path) {
            $this->get('/'.$path)->assertRedirect('/login');
        }
        $data = ['email' => 'alice@example.org', 'password' => 'Example789'];
        $this->post('/register', $data + ['name' => 'Alice', 'password_confirmation' => $data['password'], 'role' => 'admin'])->assertRedirect();
        $this->assertAuthenticated();
        $this->assertSame('user', User::first()->role);
        $this->post('/logout');
        $this->assertGuest();
        $this->post('/login', ['password' => 'wrong'] + $data)->assertSessionHasErrors('email');
        $this->post('/login', $data);
        $this->assertAuthenticated();
    }

    public function test_course_permissions(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $data = ['name' => 'Private Algebra', 'duration' => 4, 'fee' => 50, 'difficulty' => 'Easy', 'user_id' => $b->id];
        $this->actingAs($a)->post('/courses', $data)->assertRedirect();
        $c = Course::sole();
        $this->assertEquals($a->id, $c->user_id);
        $url = '/courses/'.$c->id;
        $this->get($url)->assertOk();
        $this->actingAs($b)->get('/courses')->assertOk()->assertDontSee($c->name);
        $this->get($url)->assertForbidden();
        $this->get($url.'/edit')->assertForbidden();
        $this->put($url, $data)->assertForbidden();
        $this->delete($url)->assertForbidden();
        $this->actingAs($admin)->get('/courses')->assertSee($c->name);
        $this->get($url)->assertOk();
        $this->put($url, ['name' => 'Updated'] + $data)->assertRedirect();
        $this->assertSame('Updated', $c->refresh()->name);
        $this->delete($url)->assertRedirect();
        $this->assertModelMissing($c);
    }
}
