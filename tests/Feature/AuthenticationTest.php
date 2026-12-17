<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_pages_are_available_to_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('register'));

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('login'));
    }

    public function test_welcome_page_links_to_login_and_registration(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('Connectez-vous pour appeler l’agence')
            ->assertDontSee('tel:0666421345');
    }

    public function test_logged_in_client_can_call_from_the_welcome_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('href="tel:0666421345"', false)
            ->assertSee('06 66 42 13 45');
    }

    public function test_admin_does_not_get_client_call_links_on_the_welcome_page(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Accéder à l’espace administrateur')
            ->assertDontSee('tel:0666421345');
    }

    public function test_welcome_page_lists_active_vehicles_from_the_database(): void
    {
        Vehicle::create([
            'name' => 'Voiture Base',
            'category' => 'Citadine',
            'description' => 'Chargée depuis la base de données.',
            'image_path' => 'images/cars/fiat-500.jpg',
            'price_per_day' => 88,
            'seats' => 4,
            'fuel' => 'Essence',
            'transmission' => 'Automatique',
            'is_active' => true,
        ]);
        Vehicle::create([
            'name' => 'Voiture Masquée',
            'category' => 'SUV',
            'price_per_day' => 100,
            'seats' => 5,
            'fuel' => 'Diesel',
            'transmission' => 'Manuelle',
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Voiture Base')
            ->assertSee('88 €')
            ->assertDontSee('Voiture Masquée');
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Camille Martin',
            'email' => 'CAMILLE@example.com',
            'password' => 'route-securisee-2026',
            'password_confirmation' => 'route-securisee-2026',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Camille Martin',
            'email' => 'camille@example.com',
        ]);
        $this->assertTrue(Hash::check(
            'route-securisee-2026',
            User::where('email', 'camille@example.com')->firstOrFail()->password,
        ));
    }

    public function test_user_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'camille@example.com',
            'password' => Hash::make('route-securisee-2026'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'camille@example.com',
            'password' => 'route-securisee-2026',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_admin_sign_in_redirects_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_registration_cannot_grant_admin_access(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Client',
            'email' => 'client@example.com',
            'password' => 'route-securisee-2026',
            'password_confirmation' => 'route-securisee-2026',
            'is_admin' => true,
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'client@example.com',
            'is_admin' => false,
        ]);
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        $this->post(route('login.store'), [
            'email' => 'unknown@example.com',
            'password' => 'incorrect',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
