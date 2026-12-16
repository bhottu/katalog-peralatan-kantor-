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

    public function test_admin_can_add_category_and_both_roles_can_list(): void
    {
        $this->actingAs($this->admin())->post('/categories', ['name' => 'Kendaraan'])
            ->assertSessionHasNoErrors()->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Kendaraan']);

        foreach ([$this->admin(), $this->viewer()] as $user) {
            $this->actingAs($user)->get('/categories')->assertOk()->assertSee('Kendaraan');
        }
    }

    public function test_category_name_is_required_and_unique(): void
    {
        $admin = $this->admin();
        Category::create(['name' => 'Elektronik']);

        $this->actingAs($admin)->post('/categories', ['name' => ''])->assertSessionHasErrors('name');
        $this->actingAs($admin)->post('/categories', ['name' => 'Elektronik'])->assertSessionHasErrors('name');
        $this->assertDatabaseCount('categories', 1);
    }

    public function test_viewer_cannot_add_category_via_direct_request(): void
    {
        $this->actingAs($this->viewer())->post('/categories', ['name' => 'Ilegal'])->assertForbidden();
        $this->assertDatabaseMissing('categories', ['name' => 'Ilegal']);
    }

    public function test_sidebar_has_no_add_equipment_or_profile_menu(): void
    {
        $html = $this->actingAs($this->admin())->get('/dashboard')->getContent();
        preg_match('#<aside.*?</aside>#s', $html, $m);
        $sidebar = $m[0] ?? '';
        $this->assertStringContainsString('Kategori', $sidebar);
        $this->assertStringNotContainsString('Tambah Peralatan', $sidebar);
        $this->assertStringNotContainsString('Profil Saya', $sidebar);
        $this->assertStringContainsString('Profil Saya', $html); // tetap ada di dropdown header
    }

    public function test_guest_cannot_add_category(): void
    {
        $this->post('/categories', ['name' => 'Anon'])->assertRedirect(route('login'));
        $this->assertDatabaseMissing('categories', ['name' => 'Anon']);
    }
}
