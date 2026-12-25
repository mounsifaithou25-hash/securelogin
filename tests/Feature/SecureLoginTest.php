<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecureLoginTest extends TestCase
{
    use RefreshDatabase;

    private function login(User $user, string $password = 'password')
    {
        return $this->post('/login', ['email' => $user->email, 'password' => $password]);
    }

    public function test_connexion_correcte(): void
    {
        $user = User::factory()->create();
        $this->login($user)->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    public function test_mot_de_passe_incorrect(): void
    {
        $this->login(User::factory()->create(), 'faux')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseHas('login_attempts', ['status' => 'failed']);
    }

    public function test_blocage_puis_reconnexion(): void
    {
        $user = User::factory()->create();
        for ($i = 1; $i <= 4; $i++) {
            $this->login($user, 'faux')->assertStatus(302);
        }
        $this->login($user, 'faux')->assertStatus(429);   // 5e échec : blocage
        $this->login($user)->assertStatus(429);           // même le bon mot de passe
        $this->assertGuest();
        $this->travel(61)->seconds();
        $this->login($user)->assertRedirect('/home');
    }

    public function test_droits_admin_et_utilisateur(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }
}
