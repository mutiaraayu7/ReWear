<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_admin_can_log_in_and_open_the_dashboard(): void
    {
        $this->seed();
        $pengguna = Pengguna::where('email', 'admin@rewear.local')->firstOrFail();

        $response = $this->post(route('login.store'), [
            'email' => 'admin@rewear.local',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($pengguna);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        Pengguna::factory()->create([
            'email' => 'nonaktif@rewear.local',
            'password' => 'password',
            'status' => 'Nonaktif',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'nonaktif@rewear.local',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_from_an_existing_session(): void
    {
        $pengguna = Pengguna::factory()->create([
            'email' => 'pengguna@rewear.local',
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => 'pengguna@rewear.local',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $pengguna->update(['status' => 'Nonaktif']);
        Auth::forgetGuards();

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        Pengguna::factory()->create([
            'email' => 'admin@rewear.local',
            'password' => 'password',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@rewear.local',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $pengguna = Pengguna::factory()->create();

        $response = $this->actingAs($pengguna)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_authenticated_home_and_dashboard_render_the_logout_form(): void
    {
        $pengguna = Pengguna::factory()->create();

        $this->actingAs($pengguna)
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('method="POST"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('>Keluar</button>', false);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('>Keluar</button>', false);
    }

    public function test_shared_navigation_is_consistent_for_guest_and_authenticated_pages(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('class="navbar rewear-navbar"', false)
            ->assertSee('href="'.route('catalog').'"', false)
            ->assertSee('href="'.route('donation').'"', false)
            ->assertSee('href="'.route('wishlist').'"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('daftar').'"', false);

        $pengguna = Pengguna::factory()->create();

        $this->actingAs($pengguna)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('class="navbar rewear-navbar"', false)
            ->assertSee('href="'.route('dashboard').'"', false)
            ->assertSee('href="'.route('pengajuan.index').'"', false)
            ->assertSee('href="'.route('chat.index').'"', false)
            ->assertSee('href="'.route('transaksi').'"', false)
            ->assertSee('href="'.route('profile.edit').'"', false);
    }

    public function test_login_form_posts_email_and_password_to_the_login_route(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('action="'.route('login.store').'"', false);
        $response->assertSee('method="POST"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="_token"', false);
    }
}
