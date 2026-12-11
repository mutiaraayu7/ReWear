<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_sends_named_fields_and_a_csrf_token(): void
    {
        $response = $this->get(route('daftar'));

        $response->assertOk();
        $response->assertSee('name="_token"', false);
        $response->assertSee('name="nama"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="password_confirmation"', false);
    }

    public function test_valid_registration_is_saved_and_authenticates_the_user(): void
    {
        $response = $this->post(route('daftar.store'), [
            'nama' => 'ReWear Member',
            'email' => 'member@example.com',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ]);

        $response->assertRedirect(route('dashboard'));

        $pengguna = Pengguna::where('email', 'member@example.com')->firstOrFail();

        $this->assertModelExists($pengguna);
        $this->assertDatabaseHas('pengguna', [
            'nama' => 'ReWear Member',
            'email' => 'member@example.com',
        ]);
        $this->assertAuthenticatedAs($pengguna);
        $this->assertTrue(Hash::check('a-strong-password', $pengguna->password));
    }

    public function test_registration_rejects_an_email_already_in_pengguna(): void
    {
        Pengguna::factory()->create([
            'email' => 'member@example.com',
        ]);

        $response = $this->from(route('daftar'))->post(route('daftar.store'), [
            'nama' => 'Another Member',
            'email' => 'member@example.com',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ]);

        $response->assertRedirect(route('daftar'));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('pengguna', 1);
    }
}
