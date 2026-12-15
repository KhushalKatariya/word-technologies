<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_without_company_claims_or_seeded_products(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Innovating Technologies for a Better Tomorrow')
            ->assertSee('Product information coming soon')
            ->assertSee('heroBannerSlider', false)
            ->assertSee('scrollToTopBtn', false)
            ->assertSee('services-marquee--rtl', false)
            ->assertSee('services-marquee--ltr', false)
            ->assertSee('infrastructure-marquee', false)
            ->assertSee('infrastructure-card-description', false)
            ->assertSee('reviews-marquee', false)
            ->assertSee('reviews-card-description', false)
            ->assertSee('Biometric Time & Attendance')
            ->assertSee('IT & Security Integration Solutions')
            ->assertDontSee('&amp;amp;', false);

        foreach (['about', 'products.index', 'services', 'services.biometric', 'gallery', 'contact', 'privacy', 'terms', 'admin.login'] as $name) {
            $this->get(route($name))
                ->assertOk()
                ->assertDontSee('&amp;amp;', false);
        }

        $this->get(route('services'))
            ->assertOk()
            ->assertSee('data-service-filter="security"', false)
            ->assertDontSee('data-service-filter="all"', false)
            ->assertDontSee('service-quick-jump', false);

        foreach (array_keys(collect(config('megha.services'))->keyBy('id')->all()) as $serviceSlug) {
            if ($serviceSlug !== 'biometric-time-attendance') {
                $this->get(route('services.show', $serviceSlug))->assertOk();
            }
        }

        $this->get(route('services.show', 'non-existent-service'))->assertNotFound();

        $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_enquiry_is_validated_and_persisted(): void
    {
        $details = [
            'name' => 'Jamie Customer',
            'email' => 'jamie@example.com',
            'phone' => '+1 555 0100',
            'company_name' => 'Example Company',
            'interested_in' => 'General enquiry',
            'message' => 'Please contact me with more information.',
        ];

        $this->post(route('contact.submit'), $details)
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enquiries', [
            'email' => 'jamie@example.com',
            'status' => 'new',
        ]);
        $this->assertDatabaseCount('enquiries', 1);
    }

    public function test_enquiry_honeypot_rejects_submission_without_storing_it(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Automated submission',
            'email' => 'bot@example.com',
            'message' => 'Spam',
            'website' => 'https://example.invalid',
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_only_an_administrator_can_access_the_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard');
    }

    public function test_admin_can_create_product_and_public_catalog_only_shows_published_products(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $category = Category::query()->create(['name' => 'Verified category', 'slug' => 'verified-category']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Published item',
            'slug' => 'published-item',
            'category_id' => $category->id,
            'summary' => 'Company-supplied summary.',
            'specifications_text' => "Spec A\nSpec B",
            'features_text' => 'Feature A',
            'applications_text' => 'Application A',
            'is_published' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['slug' => 'published-item', 'is_published' => true]);
        $this->get(route('products.index'))->assertOk()->assertSee('Published item');

        Product::query()->create(['name' => 'Draft item', 'slug' => 'draft-item', 'is_published' => false]);
        $this->get(route('products.index'))->assertDontSee('Draft item');

        $product = Product::query()->where('slug', 'published-item')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Updated item',
            'slug' => 'published-item',
            'category_id' => $category->id,
            'is_published' => '1',
        ])->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated item']);

        $this->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_product_image_upload_is_stored_on_the_public_disk(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Image product',
            'slug' => 'image-product',
            'image' => UploadedFile::fake()->image('product.png'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'image-product')->firstOrFail();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_admin_login_requires_and_establishes_an_administrator_session(): void
    {
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        $admin->forceFill(['is_admin' => true])->save();

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_save_verified_contact_settings_and_update_enquiry_status(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $enquiry = Enquiry::query()->create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'message' => 'Please respond.',
        ]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'company_email' => 'contact@example.com',
            'company_phone' => '+1 555 0100',
            'company_whatsapp' => '',
            'company_address' => '',
            'home_hero_title' => '',
            'home_hero_text' => '',
            'about_intro' => '',
            'mission' => '',
            'vision' => '',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('website_settings', ['key' => 'company_email', 'value' => 'contact@example.com']);
        $this->get(route('contact'))->assertSee('contact@example.com');

        $this->patch(route('admin.enquiries.update', $enquiry), ['status' => 'resolved'])
            ->assertRedirect(route('admin.enquiries.show', $enquiry));
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'resolved']);
    }
}
