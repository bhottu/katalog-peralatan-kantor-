<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentAccessTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function viewer(): User
    {
        return User::factory()->create(['role' => 'viewer']);
    }

    private function item(string $code = 'LAP-001'): Equipment
    {
        $cat = Category::firstOrCreate(['name' => 'Elektronik']);

        return Equipment::create(['code' => $code, 'name' => 'Laptop', 'category_id' => $cat->id, 'is_active' => true]);
    }

    public function test_viewer_cannot_modify_data_via_backend(): void
    {
        $item = $this->item();
        $viewer = $this->viewer();
        $payload = ['code' => 'NEW-1', 'name' => 'X', 'category_id' => $item->category_id, 'is_active' => 1];

        $this->actingAs($viewer)->post('/equipment', $payload)->assertForbidden();
        $this->actingAs($viewer)->put("/equipment/{$item->id}", $payload)->assertForbidden();
        $this->actingAs($viewer)->delete("/equipment/{$item->id}")->assertForbidden();

        $this->assertDatabaseCount('equipment', 1);
        $this->assertDatabaseHas('equipment', ['id' => $item->id, 'code' => 'LAP-001']);
    }

    public function test_adding_duplicate_code_is_rejected(): void
    {
        $item = $this->item('DUP-1');

        $this->actingAs($this->admin())
            ->post('/equipment', ['code' => 'DUP-1', 'name' => 'Lain', 'category_id' => $item->category_id, 'is_active' => 1])
            ->assertSessionHasErrors('code');

        $this->assertDatabaseCount('equipment', 1);
    }

    public function test_update_without_changing_code_succeeds(): void
    {
        $item = $this->item('KEEP-1');

        $this->actingAs($this->admin())
            ->put("/equipment/{$item->id}", ['code' => 'KEEP-1', 'name' => 'Nama Baru', 'category_id' => $item->category_id, 'is_active' => 0])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', ['id' => $item->id, 'code' => 'KEEP-1', 'name' => 'Nama Baru', 'is_active' => 0]);
    }

    public function test_api_requires_authentication(): void
    {
        $this->getJson('/api/equipment')->assertUnauthorized();
        $this->get('/api/equipment')->assertUnauthorized();

        $this->item();
        $this->actingAs($this->viewer())->getJson('/api/equipment')
            ->assertOk()->assertJsonPath('data.0.code', 'LAP-001');
    }

    public function test_dashboard_pages_render_for_both_roles(): void
    {
        $this->item();
        foreach ([$this->admin(), $this->viewer()] as $user) {
            foreach (['/dashboard', '/equipment', '/profile', '/settings'] as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }
        $this->actingAs($this->viewer())->get('/equipment/create')->assertForbidden();
        $this->actingAs($this->admin())->get('/equipment/create')->assertOk();
    }

    public function test_user_can_update_profile_and_password(): void
    {
        $user = $this->viewer();
        $this->actingAs($user)->put('/profile', ['name' => 'Nama Baru'])->assertSessionHasNoErrors();
        $this->assertSame('Nama Baru', $user->fresh()->name);

        $this->actingAs($user)->put('/settings/password', [
            'current_password' => 'password', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasNoErrors();
    }
}
