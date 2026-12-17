<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_open_admin_pages(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_bootstrap_command_promotes_an_existing_account(): void
    {
        $user = User::factory()->create();

        $this->artisan('app:make-admin', ['email' => $user->email])
            ->assertExitCode(0);

        $this->assertTrue($user->fresh()->is_admin);

        $this->artisan('app:make-admin', ['email' => 'missing@example.com'])
            ->assertExitCode(1);
    }

    public function test_admin_can_open_all_management_pages(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.vehicles.index'))->assertOk();
        $this->get(route('admin.vehicles.create'))->assertOk();
        $this->get(route('admin.reservations.index'))->assertOk();
        $this->get(route('admin.reservations.create'))->assertOk();
    }

    public function test_admin_navigation_highlights_the_current_section(): void
    {
        $response = $this->actingAs($this->createAdmin())
            ->get(route('admin.reservations.index'))
            ->assertOk();

        $response
            ->assertSee('href="'.route('admin.reservations.index').'"', false)
            ->assertSee('bg-ink text-white', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee(
                'href="'.route('admin.dashboard').'" class="whitespace-nowrap rounded-full px-4 py-2 text-slate-600',
                false,
            );
    }

    public function test_customer_can_filter_catalog_and_only_sees_their_own_reservations(): void
    {
        $customer = User::factory()->create();
        $anotherCustomer = User::factory()->create();
        $cityCar = $this->createVehicle(['name' => 'Citadine Demo', 'category' => 'Citadine', 'price_per_day' => 40]);
        $premiumCar = $this->createVehicle(['name' => 'Berline Demo', 'category' => 'Berline', 'price_per_day' => 120]);
        $reservation = Reservation::create([
            'user_id' => $customer->id,
            'vehicle_id' => $cityCar->id,
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'status' => Reservation::STATUS_ACCEPTED,
        ]);
        Reservation::create([
            'user_id' => $anotherCustomer->id,
            'vehicle_id' => $premiumCar->id,
            'start_date' => now()->addDays(6)->toDateString(),
            'end_date' => now()->addDays(8)->toDateString(),
            'status' => Reservation::STATUS_ACCEPTED,
        ]);

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Voitures disponibles au catalogue')
            ->assertDontSee('Citadine Demo');

        $this->get(route('dashboard.catalog', ['category' => 'Citadine', 'max_price' => 50]))
            ->assertOk()
            ->assertSee('Citadine Demo')
            ->assertDontSee('Berline Demo')
            ->assertDontSee('Acceptée');

        $this->get(route('dashboard.reservations'))
            ->assertOk()
            ->assertSee('Citadine Demo')
            ->assertSee('Acceptée')
            ->assertDontSee('Berline Demo')
            ->assertDontSee((string) $anotherCustomer->email);

        $this->assertSame($customer->id, $reservation->fresh()->user_id);
    }

    public function test_client_navigation_highlights_the_current_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard.catalog'))
            ->assertOk()
            ->assertSee('href="'.route('dashboard.catalog').'"', false)
            ->assertSee('bg-ink text-white', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_admin_can_create_a_booking_but_cannot_accept_overlapping_dates(): void
    {
        $admin = $this->createAdmin();
        $customer = User::factory()->create();
        $vehicle = $this->createVehicle();
        $start = now()->addDays(10)->toDateString();
        $end = now()->addDays(12)->toDateString();

        $this->actingAs($admin)
            ->post(route('admin.reservations.store'), [
                'user_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'start_date' => $start,
                'end_date' => $end,
                'status' => Reservation::STATUS_ACCEPTED,
            ])
            ->assertRedirect(route('admin.reservations.index'));

        $this->assertDatabaseHas('reservations', [
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'status' => Reservation::STATUS_ACCEPTED,
        ]);

        $this->post(route('admin.reservations.store'), [
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => now()->addDays(11)->toDateString(),
            'end_date' => now()->addDays(13)->toDateString(),
            'status' => Reservation::STATUS_ACCEPTED,
        ])->assertSessionHasErrors('availability');

        $this->post(route('admin.reservations.store'), [
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => now()->addDays(11)->toDateString(),
            'end_date' => now()->addDays(13)->toDateString(),
            'status' => Reservation::STATUS_REFUSED,
            'admin_note' => 'Voiture déjà réservée.',
        ])->assertRedirect(route('admin.reservations.index'));

        $this->assertDatabaseCount('reservations', 2);
    }

    public function test_vehicle_availability_endpoint_reports_conflicts(): void
    {
        $admin = $this->createAdmin();
        $customer = User::factory()->create();
        $vehicle = $this->createVehicle();
        $start = now()->addDays(20)->toDateString();
        $end = now()->addDays(22)->toDateString();

        Reservation::create([
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'start_date' => $start,
            'end_date' => $end,
            'status' => Reservation::STATUS_ACCEPTED,
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.reservations.availability', [
                'vehicle_id' => $vehicle->id,
                'start_date' => now()->addDays(21)->toDateString(),
                'end_date' => now()->addDays(23)->toDateString(),
            ]))
            ->assertOk()
            ->assertJsonPath('available', false);
    }

    public function test_admin_can_manage_users_and_vehicles(): void
    {
        $admin = $this->createAdmin();
        $customer = User::factory()->create();
        $vehicle = $this->createVehicle(['image_path' => 'images/cars/fiat-500.jpg']);
        $this->actingAs($admin);

        $this->put(route('admin.users.update', $customer), [
            'name' => 'Updated Client',
            'email' => $customer->email,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame('Updated Client', $customer->fresh()->name);

        $this->put(route('admin.vehicles.update', $vehicle), [
            'name' => 'Updated Vehicle',
            'category' => $vehicle->category,
            'price_per_day' => 55,
            'seats' => 5,
            'fuel' => $vehicle->fuel,
            'transmission' => $vehicle->transmission,
            'is_active' => 1,
        ])->assertRedirect(route('admin.vehicles.index'));

        $this->assertSame('55.00', $vehicle->fresh()->price_per_day);
        $this->assertSame('images/cars/fiat-500.jpg', $vehicle->fresh()->image_path);

        $this->delete(route('admin.vehicles.destroy', $vehicle))
            ->assertRedirect(route('admin.vehicles.index'));

        $this->delete(route('admin.users.destroy', $customer))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $customer->id]);
        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
    }

    public function test_admin_can_add_a_vehicle_to_the_client_catalog(): void
    {
        Storage::fake('public');

        $this->actingAs($this->createAdmin())
            ->post(route('admin.vehicles.store'), [
                'name' => 'New City Car',
                'category' => 'Citadine',
                'description' => 'Compacte pour la ville.',
                'image' => UploadedFile::fake()->createWithContent(
                    'new-city-car.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jGhcAAAAASUVORK5CYII='),
                ),
                'price_per_day' => 45,
                'seats' => 4,
                'fuel' => 'Essence',
                'transmission' => 'Automatique',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.vehicles.index'));

        $this->assertDatabaseHas('vehicles', [
            'name' => 'New City Car',
            'is_active' => true,
        ]);

        $vehicle = Vehicle::where('name', 'New City Car')->firstOrFail();
        $this->assertStringStartsWith('vehicles/', $vehicle->image_path);
        Storage::disk('public')->assertExists($vehicle->image_path);
        $this->assertStringContainsString('/storage/vehicles/', $vehicle->image_url);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function createVehicle(array $attributes = []): Vehicle
    {
        return Vehicle::create(array_merge([
            'name' => 'Demo Vehicle',
            'category' => 'Citadine',
            'price_per_day' => 50,
            'seats' => 5,
            'fuel' => 'Essence',
            'transmission' => 'Automatique',
            'is_active' => true,
        ], $attributes));
    }
}
