<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRoleFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_and_finansial_users_can_login_with_their_role(): void
    {
        User::factory()->create([
            'name' => 'HR User',
            'email' => 'hr@example.com',
            'password' => Hash::make('password'),
            'role' => 'hr',
        ]);

        User::factory()->create([
            'name' => 'Finansial User',
            'email' => 'finansial@example.com',
            'password' => Hash::make('password'),
            'role' => 'finansial',
        ]);

        $hrResponse = $this->post('/login', [
            'email' => 'hr@example.com',
            'password' => 'password',
            'role' => 'hr',
        ]);

        $hrResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'hr@example.com')->first());

        $this->post('/logout');

        $financialResponse = $this->post('/login', [
            'email' => 'finansial@example.com',
            'password' => 'password',
            'role' => 'finansial',
        ]);

        $financialResponse->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'finansial@example.com')->first());
    }
}
