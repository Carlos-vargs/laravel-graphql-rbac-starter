<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GraphQLAuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_login_success(): void
    {
        User::factory()->create(['email' => 'admin@example.com', 'password' => 'password']);

        $this->graphql('mutation { login(input: { email: "admin@example.com", password: "password" }) { token token_type user { email } } }')
            ->assertJsonPath('data.login.token_type', 'Bearer')
            ->assertJsonPath('data.login.user.email', 'admin@example.com')
            ->assertJsonStructure(['data' => ['login' => ['token']]]);
    }

    public function test_login_failure(): void
    {
        User::factory()->create(['email' => 'admin@example.com', 'password' => 'password']);

        $this->graphql('mutation { login(input: { email: "admin@example.com", password: "wrong" }) { token } }')
            ->assertJsonStructure(['errors']);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create(['email' => 'inactive@example.com', 'password' => 'password', 'is_active' => false]);

        $this->graphql('mutation { login(input: { email: "inactive@example.com", password: "password" }) { token } }')
            ->assertJsonStructure(['errors']);
    }

    public function test_me_requires_authentication(): void
    {
        $this->graphql('{ me { id email } }')->assertJsonStructure(['errors']);
    }

    public function test_logout(): void
    {
        $user = $this->actingSuperAdmin();

        $this->graphql('mutation { logout }')
            ->assertJsonPath('data.logout', true);

        $this->assertCount(0, $user->tokens);
    }

    public function test_super_admin_can_manage_users(): void
    {
        $this->actingSuperAdmin();

        $this->graphql('mutation { createUser(input: { name: "User One", email: "user1@example.com", password: "password" }) { id email } }')
            ->assertJsonPath('data.createUser.email', 'user1@example.com');
    }

    public function test_normal_user_cannot_manage_users(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        Sanctum::actingAs($user);

        $this->graphql('mutation { createUser(input: { name: "User One", email: "user1@example.com", password: "password" }) { id } }')
            ->assertJsonStructure(['errors']);
    }

    public function test_super_admin_can_manage_roles(): void
    {
        $this->actingSuperAdmin();

        $this->graphql('mutation { createRole(input: { name: "manager" }) { id name } }')
            ->assertJsonPath('data.createRole.name', 'manager');
    }

    public function test_normal_user_cannot_manage_roles(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        Sanctum::actingAs($user);

        $this->graphql('mutation { createRole(input: { name: "manager" }) { id } }')
            ->assertJsonStructure(['errors']);
    }

    public function test_permissions_are_enforced_correctly(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('users.view');
        Sanctum::actingAs($user);

        $this->graphql('{ users { data { id } paginatorInfo { total } } }')
            ->assertJsonStructure(['data' => ['users' => ['data', 'paginatorInfo']]]);

        $this->graphql('mutation { createUser(input: { name: "Denied", email: "denied@example.com", password: "password" }) { id } }')
            ->assertJsonStructure(['errors']);
    }

    private function actingSuperAdmin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('super-admin');
        Sanctum::actingAs($user);

        return $user;
    }

    private function graphql(string $query, array $variables = []): TestResponse
    {
        return $this->postJson('/graphql', [
            'query' => $query,
            'variables' => $variables,
        ]);
    }
}
