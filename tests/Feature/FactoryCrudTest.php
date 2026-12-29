<?php

namespace Tests\Feature;

use App\Models\Factory;
use App\Models\Floor;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FactoryCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create([
            'name' => 'Administrator',
            'code' => 'administrator',
            'description' => 'Full access.',
            'is_builtin' => true,
            'is_locked' => true,
        ]);

        $this->admin = User::create([
            'username' => 'admin',
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => 'secret',
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }

    public function test_index_renders_modal_and_datatable_markup(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('master-data-setup.masters-kind-factory.index'));

        $response->assertOk()
            ->assertSee('id="factoryModal"', false)
            ->assertSee('id="factoryTable"', false)
            ->assertSee('Add Company / Factory');
    }

    public function test_getdata_returns_datatables_json(): void
    {
        Factory::create([
            'code' => 'FAC-01',
            'name' => 'Alpha Knit',
            'company_no' => 'C-01',
            'day_start' => '08:00',
            'lunch_break' => '13:00-14:00',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson(route('master-data-setup.masters-kind-factory.getdata'), [
                'X-Requested-With' => 'XMLHttpRequest',
            ]);

        $response->assertOk()
            ->assertJsonPath('recordsTotal', 1)
            ->assertJsonPath('data.0.code', 'FAC-01')
            ->assertJsonPath('data.0.name', 'Alpha Knit')
            ->assertJsonPath('data.0.is_active', 'Yes');
    }

    public function test_store_creates_factory_and_validates_fields(): void
    {
        $this->actingAs($this->admin)
            ->postJson(route('master-data-setup.masters-kind-factory.store'), [
                'code' => 'FAC-02',
                'name' => 'Beta Apparel',
                'company_no' => 'C-02',
                'day_start' => '08:30',
                'lunch_break' => '13:00-13:45',
                'is_active' => 1,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Factory Created Successfully!',
            ]);

        $this->assertDatabaseHas('factories', [
            'code' => 'FAC-02',
            'name' => 'Beta Apparel',
            'company_no' => 'C-02',
            'day_start' => '08:30',
            'is_active' => 1,
        ]);

        $this->actingAs($this->admin)
            ->postJson(route('master-data-setup.masters-kind-factory.store'), [
                'code' => 'FAC-03',
                'name' => 'Beta Apparel',
                'day_start' => '12345678901',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'day_start']);
    }

    public function test_edit_update_and_status_toggle(): void
    {
        $factory = Factory::create([
            'code' => 'FAC-10',
            'name' => 'Gamma Tex',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('master-data-setup.masters-kind-factory.edit', $factory))
            ->assertOk()
            ->assertSee('Edit Company / Factory')
            ->assertSee('FAC-10');

        $this->actingAs($this->admin)
            ->putJson(route('master-data-setup.masters-kind-factory.update', $factory), [
                'code' => 'FAC-10A',
                'name' => 'Gamma Tex',
                'company_no' => 'C-10',
                'day_start' => '09:00',
                'lunch_break' => '13:00-14:00',
                'is_active' => 1,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Factory Updated Successfully!',
            ]);

        $this->assertDatabaseHas('factories', [
            'id' => $factory->id,
            'code' => 'FAC-10A',
            'company_no' => 'C-10',
            'day_start' => '09:00',
        ]);

        $this->actingAs($this->admin)
            ->putJson(route('master-data-setup.masters-kind-factory.status', $factory))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Status Updated Successfully!',
            ]);

        $this->assertFalse((bool) $factory->fresh()->is_active);
    }

    public function test_destroy_deletes_unused_factory_and_blocks_referenced_factory(): void
    {
        $unused = Factory::create([
            'code' => 'FAC-20',
            'name' => 'Unused Factory',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->deleteJson(route('master-data-setup.masters-kind-factory.destroy', $unused))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Factory Deleted Successfully!',
            ]);

        $this->assertDatabaseMissing('factories', ['id' => $unused->id]);

        $used = Factory::create([
            'code' => 'FAC-21',
            'name' => 'Used Factory',
            'is_active' => true,
        ]);

        Floor::create([
            'factory_id' => $used->id,
            'name' => '1st Floor',
        ]);

        $this->actingAs($this->admin)
            ->deleteJson(route('master-data-setup.masters-kind-factory.destroy', $used))
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Delete kora jabe na: floors table-e eta use hocche.',
            ]);

        $this->assertDatabaseHas('factories', ['id' => $used->id]);
    }

    public function test_template_and_import_csv(): void
    {
        $this->actingAs($this->admin)
            ->get(route('master-data-setup.masters-kind-factory.template'))
            ->assertOk()
            ->assertStreamedContent("code,name,company_no,day_start,lunch_break,is_active\n");

        $csv = "code,name,company_no,day_start,lunch_break,is_active\nFAC-30,Delta Knit,C-30,08:00,13:00-14:00,1\n";
        $file = UploadedFile::fake()->createWithContent('factories.csv', $csv);

        $this->actingAs($this->admin)
            ->post(route('master-data-setup.masters-kind-factory.import'), ['file' => $file])
            ->assertSessionHas('ok', 'Imported.');

        $this->assertDatabaseHas('factories', [
            'code' => 'FAC-30',
            'name' => 'Delta Knit',
        ]);
    }
}
