<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Support\PagePermissionMap;
use Database\Seeders\LanguageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomPagePermissionTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'dric.admin.email' => null]);
        $paths = array_filter(glob(database_path('migrations/*.php')), fn ($path) => !str_contains($path, 'expand_content_block_translation_title') && !str_contains($path, 'backfill_agreement_archive_documents'));
        $this->artisan('migrate', ['--path' => array_values($paths), '--realpath' => true])->assertSuccessful();
        $this->seed([LanguageSeeder::class, RolePermissionSeeder::class]);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
        $this->actingAs($this->admin);
    }

    private function pageData(): array
    {
        return [
            'slug' => 'navidad', 'template' => 'institutional', 'status' => 'draft', 'sort_order' => 100, 'show_in_menu' => 1,
            'copy' => ['es' => ['title' => 'Navidad', 'menu_label' => 'Navidad', 'description' => 'Actividades de Navidad.'], 'en' => ['title' => 'Christmas', 'menu_label' => 'Christmas', 'description' => 'Christmas activities.']],
        ];
    }

    public function test_admin_creates_permission_links_page_and_assigns_it_through_the_existing_role_form(): void
    {
        $data = $this->pageData();
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $page = Page::where('slug', 'navidad')->firstOrFail();
        $this->get(route('admin.permissions.index'))->assertOk()->assertSee('href="'.route('admin.permissions.create').'"', false);
        $this->get(route('admin.permissions.create'))->assertOk()->assertSee('Página asociada')->assertSee('Navidad')->assertSee('permission-create-form')->assertSee('id="dashboard-sidebar"', false);
        $this->post(route('admin.permissions.store'), ['name' => ' EDITAR.NAVIDAD ', 'page_id' => $page->id])->assertSessionHasNoErrors()->assertRedirect(route('admin.permissions.index'));
        $this->assertDatabaseHas('permissions', ['name' => 'editar.navidad', 'guard_name' => 'web']);
        $this->assertSame('editar.navidad', $page->sections()->first()->settings['editor_permission']);
        $this->assertSame('draft', $page->fresh()->status);
        $this->assertArrayHasKey('editar.navidad', PagePermissionMap::editablePermissions());
        $this->get(route('admin.pages.edit', $page))->assertOk()->assertSee('value="editar.navidad"', false);
        $this->get(route('admin.roles.create'))->assertOk()->assertSee('editar.navidad');
        $this->post(route('admin.roles.store'), ['name' => 'Editor Navidad', 'permissions' => ['ver.panel', 'ver.paginas', 'editar.navidad']])->assertSessionHasNoErrors()->assertRedirect(route('admin.roles.index'));
        $role = Role::findByName('Editor Navidad', 'web');
        $this->assertTrue($role->hasPermissionTo('editar.navidad'));
        $editor = User::factory()->create();
        $editor->assignRole($role);
        $this->actingAs($editor)->get(route('admin.pages.index'))->assertOk()->assertSee('navidad');
        $this->get(route('admin.pages.edit', $page))->assertOk();
        $data['editor_permission'] = 'editar.navidad';
        $data['copy']['es']['title'] = 'Celebración de Navidad';
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Celebración de Navidad', $page->sections()->first()->settings['copy']['es']['title']);
        $this->patch(route('admin.pages.publication.update', $page), ['status' => 'published'])->assertForbidden();
        $other = User::factory()->create();
        $other->assignRole('Editor_Convenios');
        $this->actingAs($other)->get(route('admin.pages.index'))->assertOk()->assertDontSee('navidad');
        $this->get(route('admin.pages.edit', $page))->assertForbidden();
    }

    public function test_custom_permissions_can_be_selected_after_creation_without_linking_a_page(): void
    {
        $this->post(route('admin.permissions.store'), ['name' => 'editar.nueva_ventana'])->assertSessionHasNoErrors();
        $data = $this->pageData();
        $data['editor_permission'] = 'editar.nueva_ventana';
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $this->assertSame('editar.nueva_ventana', Page::where('slug', 'navidad')->firstOrFail()->sections()->first()->settings['editor_permission']);
    }

    public function test_invalid_and_duplicate_permissions_do_not_create_records_or_modify_page_access(): void
    {
        $this->post(route('admin.pages.store'), $this->pageData())->assertSessionHasNoErrors();
        $page = Page::where('slug', 'navidad')->firstOrFail();
        $base = Page::create(['slug' => 'inicio', 'page_type' => 'static']);
        $count = Permission::count();
        foreach (['', 'editar..navidad', 'editar.navidad!', 'editar.', '123', ['bad']] as $name) {
            $this->postJson(route('admin.permissions.store'), ['name' => $name])->assertUnprocessable()->assertJsonValidationErrors('name');
        }
        $this->postJson(route('admin.permissions.store'), ['name' => 'editar.noticias'])->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->postJson(route('admin.permissions.store'), ['name' => 'editar.nueva', 'page_id' => $base->id])->assertUnprocessable()->assertJsonValidationErrors('page_id');
        $this->postJson(route('admin.permissions.store'), ['name' => 'exportar.nueva', 'page_id' => $page->id])->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->assertSame($count, Permission::count());
        $this->assertNull($page->sections()->first()->settings['editor_permission']);
    }

    public function test_linked_and_system_permissions_are_protected_and_unused_custom_permissions_can_be_deleted(): void
    {
        $this->post(route('admin.pages.store'), $this->pageData())->assertSessionHasNoErrors();
        $page = Page::where('slug', 'navidad')->firstOrFail();
        $this->post(route('admin.permissions.store'), ['name' => 'editar.navidad', 'page_id' => $page->id])->assertSessionHasNoErrors();
        $permission = Permission::findByName('editar.navidad', 'web');
        $this->delete(route('admin.permissions.destroy', $permission))->assertRedirect(route('admin.permissions.index'))->assertSessionHas('error');
        $this->assertDatabaseHas('permissions', ['id' => $permission->id]);
        $system = Permission::findByName('editar.noticias', 'web');
        $this->delete(route('admin.permissions.destroy', $system))->assertRedirect();
        $this->assertDatabaseHas('permissions', ['id' => $system->id]);
        $section = $page->sections()->first();
        $settings = $section->settings;
        $settings['editor_permission'] = null;
        $section->update(['settings' => $settings]);
        $this->delete(route('admin.permissions.destroy', $permission))->assertRedirect();
        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
    }

    public function test_editors_and_other_roles_cannot_create_or_manage_permissions(): void
    {
        foreach (['Editor_Convenios', 'Coordinador'] as $name) {
            $role = Role::findOrCreate($name, 'web');
            $user = User::factory()->create();
            $user->assignRole($role);
            $user->givePermissionTo('gestionar.roles');
            $this->actingAs($user);
            $this->get(route('admin.permissions.index'))->assertForbidden();
            $this->get(route('admin.permissions.create'))->assertForbidden();
            $this->post(route('admin.permissions.store'), ['name' => 'editar.intruso'])->assertForbidden();
            $this->delete(route('admin.permissions.destroy', Permission::findByName('editar.noticias', 'web')))->assertForbidden();
        }
        $this->assertDatabaseMissing('permissions', ['name' => 'editar.intruso']);
    }
}
