<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Database\Seeders\LanguageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuidedPagePublishingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'dric.admin.email' => null]);
        $paths = array_filter(glob(database_path('migrations/*.php')), fn ($path) => !str_contains($path, 'expand_content_block_translation_title') && !str_contains($path, 'backfill_agreement_archive_documents'));
        $this->artisan('migrate', ['--path' => array_values($paths), '--realpath' => true])->assertSuccessful();
        $this->seed([LanguageSeeder::class, RolePermissionSeeder::class]);
        Storage::fake('public');
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('Admin');
        $this->actingAs($user);

        return $user;
    }

    private function payload(): array
    {
        return [
            'slug' => 'cooperacion-academica', 'template' => 'institutional', 'status' => 'published', 'sort_order' => 100, 'show_in_menu' => 1, 'editor_permission' => 'editar.noticias',
            'copy' => [
                'es' => ['title' => 'Cooperación académica', 'menu_label' => 'Cooperación', 'description' => 'Oportunidades de cooperación.', 'hero_alt' => 'Equipo de cooperación', 'cta_label' => 'Contáctanos'],
                'en' => ['title' => 'Academic cooperation', 'menu_label' => 'Cooperation', 'description' => 'Cooperation opportunities.', 'hero_alt' => 'Cooperation team', 'cta_label' => 'Contact us'],
            ],
            'cta_url' => '/contacto',
            'cards' => [['id' => 'abcdef0123456789', 'url' => 'https://www.umss.edu.bo', 'es' => ['title' => 'Universidad', 'description' => 'Información institucional.'], 'en' => ['title' => 'University', 'description' => 'Institutional information.']]],
        ];
    }

    public function test_create_edit_and_publish_bilingual_content_with_images_and_menu(): void
    {
        $this->admin();
        $this->get(route('admin.pages.create'))->assertOk()->assertSee('guided-page-form')->assertSee('Español')->assertSee('English');
        $data = $this->payload();
        $data['hero_image'] = UploadedFile::fake()->image('hero.jpg');
        $data['cards'][0]['image'] = UploadedFile::fake()->image('card.png');
        $data['gallery'] = [['id' => '1234567890abcdef', 'image' => UploadedFile::fake()->image('gallery.jpg'), 'es' => ['alt' => 'Campus'], 'en' => ['alt' => 'Campus']]];
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('admin.pages.edit', Page::first()));
        $page = Page::firstOrFail();
        $this->assertSame('guided', $page->page_type);
        $settings = $page->sections()->first()->settings;
        Storage::disk('public')->assertExists(substr($settings['hero_image'], strlen('/storage/')));
        $this->assertCount(3, Storage::disk('public')->allFiles('guided-pages'));
        $this->get(route('admin.pages.edit', $page))->assertOk()->assertSee('Academic cooperation')->assertSee('Universidad');
        $this->getJson('/api/pages/'.$page->slug.'?locale=en')->assertOk()->assertJsonPath('data.title', 'Academic cooperation')->assertJsonPath('data.sections.0.settings.cards.0.en.title', 'University');
        $menu = $this->getJson('/api/site-settings')->assertOk()->json('mobile_menu');
        $this->assertSame('Cooperación', collect($menu['es']['items'])->firstWhere('href', $page->slug)['label']);
        $this->assertSame('Cooperation', collect($menu['en']['items'])->firstWhere('href', $page->slug)['label']);
        $data = $this->payload();
        $data['copy']['en']['title'] = 'Updated cooperation';
        $data['gallery'] = [['id' => '1234567890abcdef', 'es' => ['alt' => 'Campus'], 'en' => ['alt' => 'Campus']]];
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($settings['hero_image'], $page->sections()->first()->settings['hero_image']);
        $this->assertSame($settings['cards'][0]['image'], $page->sections()->first()->settings['cards'][0]['image']);
        $data['remove_hero'] = 1;
        $data['cards'][0]['remove_image'] = 1;
        $data['gallery'] = [];
        $data['status'] = 'draft';
        $data['original_status'] = $page->fresh()->status;
        $data['original_published_at'] = $page->fresh()->published_at?->format('Y-m-d\TH:i');
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors();
        $settings = $page->sections()->first()->settings;
        $this->assertNull($settings['hero_image']);
        $this->assertNull($settings['cards'][0]['image']);
        $this->assertSame([], $settings['gallery']);
        $this->getJson('/api/pages/'.$page->slug)->assertNotFound();
        $this->assertNull(collect($this->getJson('/api/site-settings')->json('mobile_menu.es.items'))->firstWhere('href', $page->slug));
    }

    public function test_scheduled_and_archived_pages_are_hidden_and_menu_is_optional(): void
    {
        $this->admin();
        $data = $this->payload();
        $data['published_at'] = now()->addDay()->toDateTimeString();
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $this->getJson('/api/pages/'.$page->slug)->assertNotFound();
        $this->assertNull(collect($this->getJson('/api/site-settings')->json('mobile_menu.en.items'))->firstWhere('href', $page->slug));
        $this->travel(2)->days();
        $this->getJson('/api/pages/'.$page->slug)->assertOk();
        $this->travelBack();
        $data['original_status'] = $page->fresh()->status;
        $data['original_published_at'] = $page->fresh()->published_at?->format('Y-m-d\TH:i');
        $data['published_at'] = null;
        $data['show_in_menu'] = 0;
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors();
        $this->getJson('/api/pages/'.$page->slug)->assertOk();
        $this->assertNull(collect($this->getJson('/api/site-settings')->json('mobile_menu.en.items'))->firstWhere('href', $page->slug));
        $data['status'] = 'archived';
        $data['original_status'] = $page->fresh()->status;
        $data['original_published_at'] = $page->fresh()->published_at?->format('Y-m-d\TH:i');
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors();
        $this->getJson('/api/pages/'.$page->slug)->assertNotFound();
    }

    public function test_validation_blocks_collisions_unsafe_links_and_missing_translation(): void
    {
        $this->admin();
        $data = $this->payload();
        foreach (['inicio', 'noticias', '../escape', 'a/b', 'es'] as $slug) {
            $this->postJson(route('admin.pages.store'), array_replace($data, ['slug' => $slug]))->assertUnprocessable()->assertJsonValidationErrors('slug');
        }
        foreach (['javascript:alert(1)', '//evil.example', 'data:text/html,hello', '/contacto\\evil'] as $url) {
            $this->postJson(route('admin.pages.store'), array_replace($data, ['cta_url' => $url]))->assertUnprocessable()->assertJsonValidationErrors('cta_url');
        }
        unset($data['copy']['en']['title']);
        $this->postJson(route('admin.pages.store'), $data)->assertUnprocessable()->assertJsonValidationErrors('copy.en.title');
        $this->assertSame(0, Page::count());
        $data = $this->payload();
        $data['hero_image'] = UploadedFile::fake()->create('fake.svg', 1, 'image/svg+xml');
        $this->postJson(route('admin.pages.store'), $data)->assertUnprocessable()->assertJsonValidationErrors('hero_image');
        $this->post(route('admin.pages.store'), $this->payload())->assertSessionHasNoErrors();
        $this->postJson(route('admin.pages.store'), $this->payload())->assertUnprocessable()->assertJsonValidationErrors('slug');
    }

    public function test_editors_only_edit_assigned_pages_and_cannot_publish_or_create(): void
    {
        $this->admin();
        $data = $this->payload();
        $data['status'] = 'draft';
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $editor = User::factory()->create();
        $editor->givePermissionTo('editar.noticias');
        $this->actingAs($editor);
        $this->get(route('admin.pages.edit', $page))->assertOk();
        $this->get(route('admin.pages.index'))->assertOk()->assertSee($page->slug);
        $this->get(route('admin.pages.create'))->assertForbidden();
        $this->post(route('admin.pages.store'), $data)->assertForbidden();
        $this->get(route('admin.pages.index'))->assertOk()->assertDontSee('href="'.route('admin.pages.create').'"', false);
        $otherRole = \Spatie\Permission\Models\Role::findOrCreate('Coordinador', 'web');
        $coordinator = User::factory()->create();
        $coordinator->assignRole($otherRole);
        $coordinator->givePermissionTo('editar.noticias');
        $this->actingAs($coordinator)->get(route('admin.pages.index'))->assertOk()->assertDontSee('href="'.route('admin.pages.create').'"', false);
        $this->get(route('admin.pages.create'))->assertForbidden();
        $this->post(route('admin.pages.store'), $data)->assertForbidden();
        $this->actingAs($editor);
        $data['status'] = 'published';
        $data['editor_permission'] = 'editar.contacto';
        $data['copy']['es']['title'] = 'Texto actualizado';
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors();
        $this->assertSame('draft', $page->fresh()->status);
        $this->assertSame('editar.noticias', $page->sections()->first()->settings['editor_permission']);
        $other = User::factory()->create();
        $other->givePermissionTo('editar.contacto');
        $this->actingAs($other)->get(route('admin.pages.edit', $page))->assertForbidden();
        $this->put(route('admin.pages.guided.update', $page), $data)->assertForbidden();
        $this->get(route('admin.pages.index'))->assertOk()->assertDontSee($page->slug);
    }

    public function test_failed_gallery_save_rolls_back_records_and_uploads_and_urls_stay_stable(): void
    {
        $this->admin();
        $data = $this->payload();
        $data['hero_image'] = UploadedFile::fake()->image('hero.jpg');
        $data['gallery'] = [['id' => '1234567890abcdef', 'es' => ['alt' => 'Campus'], 'en' => ['alt' => 'Campus']]];
        $this->postJson(route('admin.pages.store'), $data)->assertUnprocessable()->assertJsonValidationErrors('gallery.0.image');
        $this->assertSame(0, Page::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
        $data = $this->payload();
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $data['slug'] = 'another-address';
        $this->putJson(route('admin.pages.guided.update', $page), $data)->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->assertSame('cooperacion-academica', $page->fresh()->slug);
        $this->assertSame(2, $page->translations()->count());
    }

    public function test_mixed_case_slug_is_normalized_and_editor_uses_domain_examples(): void
    {
        $this->admin();
        $this->get(route('admin.pages.create'))->assertOk()->assertSee('novalidate', false)->assertSee('https://…/es/nombre')->assertSee('https://…/en/nombre')->assertDontSee('http://localhost:3000/es/nombre');
        $data = $this->payload();
        $data['slug'] = '/Christmas/';
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $this->assertSame('christmas', Page::firstOrFail()->slug);
    }

    public function test_admin_can_change_publication_from_the_list_without_resending_content(): void
    {
        $this->admin();
        $data = $this->payload();
        $data['status'] = 'draft';
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $original = $page->sections()->first()->settings;
        $this->get(route('admin.pages.index'))->assertOk()->assertSee('Guardar estado')->assertSee(route('admin.pages.publication.update', $page), false);
        foreach (['published', 'draft', 'published', 'archived'] as $status) {
            $this->patch(route('admin.pages.publication.update', $page), ['status' => $status])->assertSessionHasNoErrors()->assertRedirect(route('admin.pages.index', ['page' => 1]).'#page-'.$page->id);
            $this->assertSame($status, $page->fresh()->status);
            $this->assertSame($original, $page->sections()->first()->settings);
            foreach (['es', 'en'] as $locale) {
                $response = $this->getJson('/api/pages/'.$page->slug.'?locale='.$locale);
                if ($status === 'published') {
                    $response->assertOk();
                    $this->assertNotNull(collect($this->getJson('/api/site-settings')->json('mobile_menu.'.$locale.'.items'))->firstWhere('href', $page->slug));
                } else {
                    $response->assertNotFound();
                    $this->assertNull(collect($this->getJson('/api/site-settings')->json('mobile_menu.'.$locale.'.items'))->firstWhere('href', $page->slug));
                }
            }
        }
        $this->patchJson(route('admin.pages.publication.update', $page), ['status' => 'invalid'])->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->assertSame('archived', $page->fresh()->status);
    }

    public function test_delete_removes_only_guided_pages_and_their_content_and_images(): void
    {
        $this->admin();
        $data = $this->payload();
        $data['hero_image'] = UploadedFile::fake()->image('hero.jpg');
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $sectionId = $page->sections()->first()->id;
        $path = substr($page->sections()->first()->settings['hero_image'], strlen('/storage/'));
        $base = Page::create(['slug' => 'inicio', 'page_type' => 'static', 'status' => 'published']);
        $this->get(route('admin.pages.index'))->assertOk()->assertSee('data-delete-page', false)->assertSee(route('admin.pages.destroy', $page), false)->assertDontSee('action="'.route('admin.pages.destroy', $base).'"', false)->assertSee('page-delete-dialog');
        Storage::disk('public')->put('images/preserve.png', 'existing image');
        $this->delete(route('admin.pages.destroy', $base))->assertForbidden();
        $this->patch(route('admin.pages.publication.update', $base), ['status' => 'draft'])->assertForbidden();
        $this->assertSame('published', $base->fresh()->status);
        $this->delete(route('admin.pages.destroy', $page), ['list_page' => 2])->assertRedirect(route('admin.pages.index', ['page' => 1]));
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
        $this->assertDatabaseMissing('page_translations', ['page_id' => $page->id]);
        $this->assertDatabaseMissing('sections', ['id' => $sectionId]);
        $this->assertDatabaseHas('pages', ['id' => $base->id]);
        Storage::disk('public')->assertMissing($path);
        Storage::disk('public')->assertExists('images/preserve.png');
        $this->getJson('/api/pages/'.$page->slug)->assertNotFound();
        $this->assertNull(collect($this->getJson('/api/site-settings')->json('mobile_menu.es.items'))->firstWhere('href', $page->slug));
    }

    public function test_editors_cannot_delete_pages_or_use_publication_controls(): void
    {
        $this->admin();
        $this->post(route('admin.pages.store'), $this->payload())->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $editor = User::factory()->create();
        $editor->givePermissionTo('editar.noticias');
        $this->actingAs($editor)->get(route('admin.pages.index'))->assertOk()->assertSee('Editar página y contenido')->assertDontSee('data-delete-page', false)->assertDontSee('Guardar estado')->assertDontSee('id="page-delete-dialog"', false);
        $this->delete(route('admin.pages.destroy', $page))->assertForbidden();
        $this->patch(route('admin.pages.publication.update', $page), ['status' => 'archived'])->assertForbidden();
        $this->assertSame('published', $page->fresh()->status);
    }

    public function test_an_older_content_form_does_not_undo_a_new_publication_state(): void
    {
        $this->admin();
        $data = $this->payload();
        $data['status'] = 'draft';
        $this->post(route('admin.pages.store'), $data)->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $data['original_status'] = 'draft';
        $data['original_published_at'] = null;
        $this->patch(route('admin.pages.publication.update', $page), ['status' => 'published'])->assertRedirect();
        $legacyData = $this->payload();
        $legacyData['status'] = 'draft';
        $this->put(route('admin.pages.guided.update', $page), $legacyData)->assertSessionHasNoErrors();
        $this->assertSame('published', $page->fresh()->status);
        $data['copy']['es']['title'] = 'Contenido actualizado';
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('published', $page->fresh()->status);
        $this->getJson('/api/pages/'.$page->slug)->assertOk()->assertJsonPath('data.title', 'Contenido actualizado');
        $data['status'] = 'archived';
        $this->putJson(route('admin.pages.guided.update', $page), $data)->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->assertSame('published', $page->fresh()->status);
        $data['original_status'] = 'published';
        $data['original_published_at'] = $page->fresh()->published_at->format('Y-m-d\TH:i');
        $data['published_at'] = $data['original_published_at'];
        $this->put(route('admin.pages.guided.update', $page), $data)->assertSessionHasNoErrors();
        $this->assertSame('archived', $page->fresh()->status);
    }
}
