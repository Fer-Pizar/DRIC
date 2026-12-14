<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteSettingModalSaveTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'dric.admin.email' => null]);
        $this->artisan('migrate', ['--path' => [
            'database/migrations/0001_01_01_000000_create_users_table.php',
            'database/migrations/2026_03_03_193129_create_permission_tables.php',
            'database/migrations/2026_09_23_000000_create_site_settings_table.php',
        ]])->assertSuccessful();
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin);
        Storage::fake('public');
    }

    public function test_json_success_confirms_persisted_logo_footer_and_menu(): void
    {
        $image = UploadedFile::fake()->createWithContent('logo.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a7V8AAAAASUVORK5CYII='));
        $this->post(route('admin.settings.topbar-logo.update'), ['_method' => 'PUT', 'topbar_logo' => $image], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('saved', true);
        Storage::disk('public')->assertExists(SiteSetting::value('topbar_logo_path'));

        $footer = array_replace(SiteSetting::DEFAULT_FOOTER_SETTINGS, ['footer_title' => 'Updated office']);
        $this->putJson(route('admin.settings.footer.update'), $footer)->assertOk()->assertJsonPath('saved', true);
        $this->assertSame('Updated office', SiteSetting::value('footer_title'));
        $menu = SiteSetting::DEFAULT_MOBILE_MENU_SETTINGS;
        $menu['es']['title'] = 'Nuevo menú';
        $this->putJson(route('admin.settings.mobile-menu.update'), ['menu' => $menu])->assertOk()->assertJsonPath('saved', true);
        $this->assertSame('Nuevo menú', json_decode(SiteSetting::value('mobile_menu_settings'), true)['es']['title']);
    }

    public function test_invalid_json_saves_never_report_success_or_change_settings(): void
    {
        $this->putJson(route('admin.settings.topbar-logo.update'), [])->assertUnprocessable()
            ->assertJsonValidationErrors('topbar_logo')->assertJsonMissing(['saved' => true]);
        $this->putJson(route('admin.settings.footer.update'), ['footer_title' => ''])->assertUnprocessable()
            ->assertJsonValidationErrors('footer_title')->assertJsonMissing(['saved' => true]);
        $this->putJson(route('admin.settings.mobile-menu.update'), ['menu' => []])->assertUnprocessable()
            ->assertJsonValidationErrors('menu.es.title')->assertJsonMissing(['saved' => true]);
        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_regular_saves_keep_redirects_and_success_messages(): void
    {
        $this->put(route('admin.settings.topbar-logo.update'), ['topbar_logo_remove' => true])
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('success');
        $this->put(route('admin.settings.footer.update'), SiteSetting::DEFAULT_FOOTER_SETTINGS)
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('success');
        $this->put(route('admin.settings.mobile-menu.update'), ['menu' => SiteSetting::DEFAULT_MOBILE_MENU_SETTINGS])
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('success');
    }

    public function test_editors_cannot_save_settings_using_json(): void
    {
        foreach (['Editor_Convenios', 'Editor_Internacionalizacion', 'Editor_Media'] as $role) {
            $editor = User::factory()->create();
            $editor->assignRole($role);
            $this->actingAs($editor);
            foreach (['topbar-logo', 'footer', 'mobile-menu'] as $section) {
                $this->putJson(route('admin.settings.'.$section.'.update'), [])->assertForbidden();
            }
        }
        $this->assertDatabaseCount('site_settings', 0);
    }
}
