<?php

namespace Tests\Feature;

use App\Models\Factory;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Screen;
use App\Models\User;
use App\Support\PermissionRegistry;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\ScreenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SpatiePermissionTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ScreenSeeder::class);

        $this->adminRole = Role::create([
            'name' => 'Administrator',
            'guard_name' => 'web',
            'code' => 'administrator',
            'description' => 'Full access.',
            'is_builtin' => true,
            'is_locked' => true,
        ]);

        $this->seed(PermissionSeeder::class);

        $this->admin = User::create([
            'username' => 'admin',
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => 'secret',
            'role_id' => $this->adminRole->id,
            'is_active' => true,
        ]);
    }

    public function test_permission_seeder_groups_all_menus_and_actions(): void
    {
        $this->assertGreaterThan(500, Permission::count());

        // Master Data Setup submenus have distinct granular permissions
        $this->assertDatabaseHas('permissions', [
            'name' => 'master-data-setup.masters-kind-factory.view',
            'group_name' => 'Master Data Setup',
            'submenu_label' => '1 · Company / Factory',
            'action' => 'view',
        ]);
        $this->assertDatabaseHas('permissions', [
            'name' => 'master-data-setup.masters-kind-factory.create',
            'group_name' => 'Master Data Setup',
            'action' => 'create',
        ]);
        $this->assertDatabaseHas('permissions', [
            'name' => 'master-data-setup.masters-kind-factory.edit',
            'group_name' => 'Master Data Setup',
            'action' => 'edit',
        ]);
        $this->assertDatabaseHas('permissions', [
            'name' => 'master-data-setup.masters-kind-factory.delete',
            'group_name' => 'Master Data Setup',
            'action' => 'delete',
        ]);
        $this->assertDatabaseHas('permissions', [
            'name' => 'master-data-setup.masters-kind-floor.view',
            'group_name' => 'Master Data Setup',
            'submenu_label' => '2 · Floors',
            'action' => 'view',
        ]);
        $this->assertDatabaseHas('permissions', [
            'name' => 'merchandising-masters.masters-kind-company.delete',
            'group_name' => 'Merchandising Masters',
            'submenu_label' => 'M1 · Company',
            'action' => 'delete',
        ]);
        $this->assertTrue($this->admin->hasRole('Administrator'));
    }

    public function test_roles_page_renders_grouped_spatie_permissions(): void
    {
        $response = $this->actingAs($this->admin)->get(route('roles.index'));

        $response->assertOk()
            ->assertSee('Grouped Menu &amp; Action Permissions', false)
            ->assertSee('Quick View / Edit (Legacy Screens)')
            ->assertSee('Master Data Setup')
            ->assertSee('1 · Company / Factory')
            ->assertSee('2 · Floors')
            ->assertSee('Merchandising Masters');
    }

    public function test_submenu_and_action_permissions_are_isolated(): void
    {
        $role = Role::create([
            'name' => 'Factory Editor Only',
            'guard_name' => 'web',
            'code' => 'factory_editor_only',
            'description' => 'Can view, create, edit factory only.',
            'is_builtin' => false,
            'is_locked' => false,
        ]);

        $role->syncPermissions([
            'master-data-setup.masters-kind-factory.view',
            'master-data-setup.masters-kind-factory.create',
            'master-data-setup.masters-kind-factory.edit',
        ]);

        $factory = Factory::create([
            'code' => 'F-1',
            'name' => 'Factory One',
            'is_active' => true,
        ]);

        $user = User::create([
            'username' => 'factory_user',
            'name' => 'Factory User',
            'email' => 'factory@example.com',
            'password' => 'secret',
            'role_id' => $role->id,
            'factory_id' => $factory->id,
            'is_active' => true,
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Can open Factory and see Add button, cannot see Floors in sidebar
        $this->actingAs($user)
            ->get(route('master-data-setup.masters-kind-factory.index'))
            ->assertOk()
            ->assertSee('1 · Company / Factory')
            ->assertSee('Add Company / Factory')
            ->assertDontSee('2 · Floors');

        // Cannot open Floors (403)
        $this->actingAs($user)
            ->get(route('master-data-setup.masters-kind-floor.index'))
            ->assertForbidden();

        // DataTables action column shows Edit but hides Delete and Status toggle
        $this->actingAs($user)
            ->getJson(route('master-data-setup.masters-kind-factory.getdata'), [
                'X-Requested-With' => 'XMLHttpRequest',
            ])
            ->assertOk()
            ->assertSee('class=\"edit\"', false)
            ->assertDontSee('delete-form', false)
            ->assertDontSee('status-toggle', false);

        // Allowed: store & update
        $this->actingAs($user)
            ->postJson(route('master-data-setup.masters-kind-factory.store'), [
                'code' => 'F-2',
                'name' => 'Factory Two',
                'is_active' => 1,
            ])
            ->assertOk();

        $this->actingAs($user)
            ->putJson(route('master-data-setup.masters-kind-factory.update', $factory), [
                'code' => 'F-1A',
                'name' => 'Factory One',
                'is_active' => 1,
            ])
            ->assertOk();

        // Blocked: delete, status toggle, template, import
        $this->actingAs($user)
            ->deleteJson(route('master-data-setup.masters-kind-factory.destroy', $factory))
            ->assertForbidden();

        $this->actingAs($user)
            ->putJson(route('master-data-setup.masters-kind-factory.status', $factory))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('master-data-setup.masters-kind-factory.template'))
            ->assertForbidden();
    }

    public function test_role_store_clones_spatie_and_legacy_permissions(): void
    {
        $source = Role::create([
            'name' => 'Template Role',
            'guard_name' => 'web',
            'code' => 'template_role',
            'description' => 'Source',
            'is_builtin' => false,
            'is_locked' => false,
        ]);

        $source->syncPermissions([
            'master-data-setup.masters-kind-factory.view',
            'master-data-setup.masters-kind-factory.create',
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('roles.store'), [
            'name' => 'Cloned Role',
            'code' => 'cloned_role',
            'description' => 'Cloned from template',
            'from' => $source->id,
        ]);

        $response->assertOk();

        $cloned = Role::where('code', 'cloned_role')->firstOrFail();
        $this->assertTrue($cloned->hasPermissionTo('master-data-setup.masters-kind-factory.view'));
        $this->assertTrue($cloned->hasPermissionTo('master-data-setup.masters-kind-factory.create'));
        $this->assertFalse($cloned->hasPermissionTo('master-data-setup.masters-kind-factory.delete'));
        $this->assertSame($cloned->id, $response->json('current'));
    }

    public function test_role_update_saves_spatie_permissions_and_auto_grants_view(): void
    {
        $role = Role::create([
            'name' => 'Floor Viewer',
            'guard_name' => 'web',
            'code' => 'floor_viewer',
            'description' => 'Test',
            'is_builtin' => false,
            'is_locked' => false,
        ]);

        // Send only .edit without .view — backend should auto-grant .view on the same submenu
        $response = $this->actingAs($this->admin)->putJson(route('roles.update', $role), [
            'name' => 'Floor Viewer',
            'description' => 'Updated',
            'mode' => 'spatie',
            'permissions' => [
                'master-data-setup.masters-kind-floor.edit',
            ],
        ]);

        $response->assertOk();

        $role->refresh();
        $this->assertTrue($role->hasPermissionTo('master-data-setup.masters-kind-floor.edit'));
        $this->assertTrue($role->hasPermissionTo('master-data-setup.masters-kind-floor.view'));
        $this->assertFalse($role->hasPermissionTo('master-data-setup.masters-kind-floor.delete'));

        // Legacy screen summary stays in sync too
        $masterScreen = Screen::where('name', 'Master Data Setup')->firstOrFail();
        $pivot = $role->screens()->find($masterScreen->id)?->pivot;
        $this->assertTrue((bool) $pivot?->can_view);
        $this->assertTrue((bool) $pivot?->can_edit);
    }

    public function test_role_update_legacy_screen_mode_syncs_spatie_permissions(): void
    {
        $role = Role::create([
            'name' => 'Legacy Sync Role',
            'guard_name' => 'web',
            'code' => 'legacy_sync_role',
            'description' => 'Test',
            'is_builtin' => false,
            'is_locked' => false,
        ]);

        $screens = Screen::orderBy('sort')->get();
        $access = $screens->map(fn ($s) => $s->name === 'Dashboard' ? 'v' : '-')->all();

        $this->actingAs($this->admin)->putJson(route('roles.update', $role), [
            'name' => 'Legacy Sync Role',
            'description' => 'Updated via legacy tab',
            'mode' => 'screens',
            'access' => $access,
        ])->assertOk();

        $role->refresh();
        $this->assertTrue($role->hasPermissionTo('dashboard.dashboard.view'));
        $this->assertFalse($role->hasPermissionTo('master-data-setup.masters-kind-factory.view'));
    }

    public function test_permission_registry_resolves_admin_and_master_routes(): void
    {
        $this->assertSame(
            'master-data-setup.masters-kind-factory.view',
            PermissionRegistry::permissionForUrl('Master-Data-Setup/factory-main', 'view')
        );
        $this->assertSame(
            'merchandising-masters.masters-kind-company.delete',
            PermissionRegistry::permissionForUrl('Merchandising-Masters/masters-kind-company', 'delete')
        );
    }
}
