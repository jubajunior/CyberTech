<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\StoreProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_home_renders_reference_style_sections(): void
    {
        $category = Category::create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'CyberBook Pro',
            'slug' => 'cyberbook-pro',
            'sku' => 'CBP-001',
            'price' => 1200,
            'stock' => 6,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-mobile-home', false)
            ->assertSee('data-mobile-nav', false)
            ->assertSee('data-mobile-store-menu', false)
            ->assertSee('data-mobile-store-menu-link', false)
            ->assertSeeText('Navigation')
            ->assertSee('data-partner-marquee', false)
            ->assertSee('data-partner-marquee-track', false)
            ->assertSee('data-collaboration-showcase', false)
            ->assertSee('data-testimonial-showcase', false)
            ->assertSee('data-testimonial-option', false)
            ->assertSee('data-testimonial-progress', false)
            ->assertDontSee('data-testimonial-organization', false)
            ->assertSee('data-testimonial-image', false)
            ->assertDontSee('data-testimonial-dot', false)
            ->assertDontSeeText('Demo showcase')
            ->assertDontSeeText('Select a partner to explore')
            ->assertSee('src="/img/cybertech-01.png"', false)
            ->assertSeeText('Popular items')
            ->assertSeeText('New arrivals')
            ->assertSeeText('Trusted partners & collaborators')
            ->assertDontSeeText('Collaboration')
            ->assertSeeText('What our partners say')
            ->assertSeeText('Dr. Tahmid Hasan')
            ->assertDontSeeText('Testimonials')
            ->assertSeeText('Northstar Labs')
            ->assertSeeText('Apex Digital')
            ->assertSeeText('Nova Commerce')
            ->assertSeeText('Vertex Solutions')
            ->assertSeeText('BrightPath')
            ->assertSeeText('Skyline Tech')
            ->assertSeeText('GreenLeaf')
            ->assertSeeText('Orbit Systems')
            ->assertSeeText('Quantum Works')
            ->assertSeeText('Pulse Studio')
            ->assertSeeText('CyberBook Pro')
            ->assertSeeInOrder([
                'Trusted partners & collaborators',
                'Fast delivery',
            ]);
    }

    public function test_digital_services_link_appears_in_desktop_and_mobile_navigation(): void
    {
        $response = $this->get(route('products.index'));

        $response->assertOk();
        $this->assertSame(
            2,
            substr_count($response->getContent(), 'href="'.route('digital-services.index').'"'),
        );
    }

    public function test_digital_services_category_links_to_services_and_smart_home_stays_hidden(): void
    {
        $smartHome = Category::create([
            'name' => 'Smart Home',
            'slug' => 'smart-home',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $smartHome->id,
            'name' => 'Legacy Smart Home Lamp',
            'slug' => 'legacy-smart-home-lamp',
            'sku' => 'SH-001',
            'price' => 1200,
            'stock' => 2,
            'is_active' => false,
        ]);

        $this->seed(StoreProductSeeder::class);

        $this->assertDatabaseHas('categories', [
            'slug' => 'digital-services',
            'name' => 'Digital Services',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('categories', [
            'id' => $smartHome->id,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $smartHome->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Digital Services')
            ->assertSeeText('4 services')
            ->assertDontSeeText('Smart Home')
            ->assertSee('href="'.route('digital-services.index').'"', false);
    }
}
