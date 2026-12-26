<?php

namespace Tests\Feature;

use App\Models\HomeHero;
use App\Models\HomeHeroAction;
use App\Models\HomeHeroMetric;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_active_hero_content_and_hides_inactive_items(): void
    {
        HomeHero::current()->update([
            'translations' => [
                'eyebrow' => ['en' => 'New arrivals', 'bn' => 'নতুন পণ্য', 'ar' => 'وصل حديثًا'],
                'heading' => ['en' => '<script>alert(1)</script>', 'bn' => 'নতুন প্রযুক্তি', 'ar' => 'تقنية جديدة'],
                'highlighted_heading' => ['en' => 'Bright future', 'bn' => 'উজ্জ্বল ভবিষ্যৎ', 'ar' => 'مستقبل مشرق'],
                'description' => ['en' => 'A dynamic homepage banner.', 'bn' => 'গতিশীল ব্যানার।', 'ar' => 'لافتة رئيسية ديناميكية.'],
                'image_alt' => ['en' => 'Laptop on a desk', 'bn' => 'ডেস্কে ল্যাপটপ', 'ar' => 'حاسوب محمول على مكتب'],
                'offer_label' => ['en' => '', 'bn' => '', 'ar' => ''],
                'offer_text' => ['en' => '', 'bn' => '', 'ar' => ''],
            ],
        ]);
        HomeHeroAction::create([
            'translations' => [
                'label' => [
                    'en' => '<img src=x onerror=alert(1)>',
                    'bn' => 'পণ্য দেখুন',
                    'ar' => 'تصفح المنتجات',
                ],
            ],
            'label' => 'পণ্য দেখুন',
            'href' => '/products',
            'style' => 'primary',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        HomeHeroAction::create([
            'translations' => ['label' => ['en' => 'Hidden button', 'bn' => 'লুকানো বোতাম', 'ar' => 'زر مخفي']],
            'label' => 'লুকানো বোতাম',
            'href' => '/hidden',
            'style' => 'secondary',
            'sort_order' => 2,
            'is_active' => false,
        ]);
        HomeHeroMetric::create([
            'translations' => [
                'value' => ['en' => '12+', 'bn' => '১২+', 'ar' => '١٢+'],
                'label' => ['en' => 'Happy customers', 'bn' => 'সন্তুষ্ট গ্রাহক', 'ar' => 'عملاء سعداء'],
            ],
            'value' => '১২+',
            'label' => 'সন্তুষ্ট গ্রাহক',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        HomeHeroMetric::create([
            'translations' => [
                'value' => ['en' => '0', 'bn' => '০', 'ar' => '٠'],
                'label' => ['en' => 'Hidden stat', 'bn' => 'লুকানো পরিসংখ্যান', 'ar' => 'إحصائية مخفية'],
            ],
            'value' => '০',
            'label' => 'লুকানো পরিসংখ্যান',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSeeText('Bright future')
            ->assertSeeText('A dynamic homepage banner.')
            ->assertSeeText('12+')
            ->assertSeeText('Happy customers')
            ->assertDontSeeText('Hidden button')
            ->assertDontSeeText('Hidden stat')
            ->assertDontSeeText('-20% OFF');

        $this->withSession(['locale' => 'bn'])
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('নতুন প্রযুক্তি')
            ->assertSeeText('পণ্য দেখুন')
            ->assertSeeText('সন্তুষ্ট গ্রাহক');

        $this->withSession(['locale' => 'ar'])
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('تقنية جديدة')
            ->assertSeeText('تصفح المنتجات')
            ->assertSeeText('عملاء سعداء');
    }

    public function test_home_shows_existing_hero_copy_in_all_supported_languages(): void
    {
        foreach ([
            'en' => ['Your next tech', 'Start shopping', 'Products'],
            'bn' => ['আপনার পরের টেক', 'কেনাকাটা শুরু করুন', 'পণ্য'],
            'ar' => ['تقنيتك القادمة', 'ابدأ التسوق', 'المنتجات'],
        ] as $locale => [$heading, $actionLabel, $metricLabel]) {
            $this->withSession(['locale' => $locale])
                ->get(route('home'))
                ->assertOk()
                ->assertSeeText($heading)
                ->assertSeeText($actionLabel)
                ->assertSeeText($metricLabel);
        }
    }

    public function test_home_hides_the_hero_when_it_is_deactivated(): void
    {
        HomeHero::current()->update([
            'heading' => 'This banner is disabled',
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSeeText('This banner is disabled')
            ->assertDontSeeText('কেনাকাটা শুরু করুন')
            ->assertDontSeeText('315+');
    }

    public function test_super_admin_can_update_hero_and_manage_buttons_and_stats(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $action = HomeHeroAction::firstOrFail();
        $metric = HomeHeroMetric::firstOrFail();

        $this->actingAs($superAdmin)
            ->get(route('admin.home-hero.index'))
            ->assertOk()
            ->assertSeeText('Hero section')
            ->assertSeeText('Add hero button')
            ->assertSeeText('Add hero stat')
            ->assertSee('name="translations[heading][en]"', false)
            ->assertSee('name="translations[heading][bn]"', false)
            ->assertSee('name="translations[heading][ar]"', false);

        $this->put(route('admin.home-hero.update'), [
            'translations' => [
                'eyebrow' => ['en' => 'New arrivals', 'bn' => 'নতুন এসেছে', 'ar' => 'وصل حديثًا'],
                'heading' => ['en' => 'Your next device', 'bn' => 'আপনার পরের ডিভাইস', 'ar' => 'جهازك القادم'],
                'highlighted_heading' => ['en' => 'starts here', 'bn' => 'এখানেই শুরু', 'ar' => 'يبدأ من هنا'],
                'description' => ['en' => 'Updated banner copy.', 'bn' => 'আপডেট করা ব্যানার।', 'ar' => 'نص اللافتة المحدث.'],
                'image_alt' => ['en' => 'A laptop on a desk', 'bn' => 'ডেস্কে একটি ল্যাপটপ', 'ar' => 'حاسوب محمول على مكتب'],
                'offer_label' => ['en' => '', 'bn' => '', 'ar' => ''],
                'offer_text' => ['en' => 'Weekend deal', 'bn' => 'সাপ্তাহিক ছুটির অফার', 'ar' => 'عرض نهاية الأسبوع'],
            ],
            'image_url' => 'https://cdn.example.test/hero.jpg',
            'is_active' => '1',
        ])->assertRedirect(route('admin.home-hero.index'));

        $this->assertDatabaseHas('home_heroes', [
            'id' => 1,
            'heading' => 'আপনার পরের ডিভাইস',
            'image_url' => 'https://cdn.example.test/hero.jpg',
            'offer_label' => '',
            'offer_text' => 'সাপ্তাহিক ছুটির অফার',
            'is_active' => true,
        ]);
        $this->assertSame('Your next device', HomeHero::current()->translated('heading', 'en'));
        $this->assertSame('جهازك القادم', HomeHero::current()->translated('heading', 'ar'));

        $this->post(route('admin.home-hero.actions.store'), [
            'translations' => ['label' => ['en' => 'Browse devices', 'bn' => 'ডিভাইস দেখুন', 'ar' => 'تصفح الأجهزة']],
            'href' => '/products',
            'style' => 'primary',
            'sort_order' => 3,
            'is_active' => '1',
        ])->assertRedirect(route('admin.home-hero.index'));

        $createdAction = HomeHeroAction::where('label', 'ডিভাইস দেখুন')->firstOrFail();
        $this->put(route('admin.home-hero.actions.update', $action), [
            'translations' => ['label' => ['en' => 'Explore collection', 'bn' => 'কালেকশন দেখুন', 'ar' => 'استكشف المجموعة']],
            'href' => '#featured',
            'style' => 'secondary',
            'sort_order' => 0,
        ])->assertRedirect(route('admin.home-hero.index'));
        $this->assertDatabaseHas('home_hero_actions', [
            'id' => $action->id,
            'label' => 'কালেকশন দেখুন',
            'href' => '#featured',
            'is_active' => false,
        ]);
        $this->assertSame('Explore collection', $action->fresh()->translated('label', 'en'));
        $this->assertSame('استكشف المجموعة', $action->fresh()->translated('label', 'ar'));
        $this->delete(route('admin.home-hero.actions.destroy', $createdAction))
            ->assertRedirect(route('admin.home-hero.index'));
        $this->assertDatabaseMissing('home_hero_actions', ['id' => $createdAction->id]);

        $this->post(route('admin.home-hero.metrics.store'), [
            'translations' => [
                'value' => ['en' => '1,000+', 'bn' => '১,০০০+', 'ar' => '١٬٠٠٠+'],
                'label' => ['en' => 'Orders delivered', 'bn' => 'ডেলিভার হওয়া অর্ডার', 'ar' => 'طلبات تم توصيلها'],
            ],
            'sort_order' => 3,
            'is_active' => '1',
        ])->assertRedirect(route('admin.home-hero.index'));

        $createdMetric = HomeHeroMetric::where('value', '১,০০০+')->firstOrFail();
        $this->put(route('admin.home-hero.metrics.update', $metric), [
            'translations' => [
                'value' => ['en' => '5.0★', 'bn' => '৫.০★', 'ar' => '٥٫٠★'],
                'label' => ['en' => 'Customer rating', 'bn' => 'কাস্টমার রেটিং', 'ar' => 'تقييم العملاء'],
            ],
            'sort_order' => 0,
        ])->assertRedirect(route('admin.home-hero.index'));
        $this->assertDatabaseHas('home_hero_metrics', [
            'id' => $metric->id,
            'value' => '৫.০★',
            'label' => 'কাস্টমার রেটিং',
            'is_active' => false,
        ]);
        $this->assertSame('5.0★', $metric->fresh()->translated('value', 'en'));
        $this->assertSame('تقييم العملاء', $metric->fresh()->translated('label', 'ar'));
        $this->delete(route('admin.home-hero.metrics.destroy', $createdMetric))
            ->assertRedirect(route('admin.home-hero.index'));
        $this->assertDatabaseMissing('home_hero_metrics', ['id' => $createdMetric->id]);
    }

    public function test_super_admin_must_provide_hero_copy_in_all_three_languages(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->from(route('admin.home-hero.index'))
            ->put(route('admin.home-hero.update'), [
                'translations' => [
                    'eyebrow' => ['en' => 'New', 'bn' => 'নতুন', 'ar' => 'جديد'],
                    'heading' => ['en' => 'New device', 'bn' => 'নতুন ডিভাইস'],
                    'highlighted_heading' => ['en' => 'starts here', 'bn' => 'এখানেই শুরু', 'ar' => 'يبدأ من هنا'],
                    'description' => ['en' => 'Description', 'bn' => 'বর্ণনা', 'ar' => 'الوصف'],
                    'image_alt' => ['en' => 'Laptop', 'bn' => 'ল্যাপটপ', 'ar' => 'حاسوب محمول'],
                    'offer_label' => ['en' => '', 'bn' => '', 'ar' => ''],
                    'offer_text' => ['en' => '', 'bn' => '', 'ar' => ''],
                ],
                'image_url' => 'https://cdn.example.test/hero.jpg',
            ])
            ->assertSessionHasErrors('translations.heading.ar');

        $this->assertDatabaseHas('home_heroes', [
            'id' => 1,
            'heading' => 'আপনার পরের টেক',
        ]);
    }

    public function test_guests_and_customers_cannot_manage_the_hero(): void
    {
        $this->get(route('admin.home-hero.index'))
            ->assertRedirect(route('login'));

        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->put(route('admin.home-hero.update'), [
                'translations' => [],
                'image_url' => 'https://cdn.example.test/unauthorized.jpg',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('home_heroes', ['heading' => 'Unauthorized']);
    }

    public function test_hero_button_rejects_unsafe_link_targets(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        foreach (['javascript:alert(1)', '//outside.example.test', '/\\outside.example.test'] as $href) {
            $this->actingAs($superAdmin)
                ->from(route('admin.home-hero.index'))
                ->post(route('admin.home-hero.actions.store'), [
                    'label' => 'Unsafe action',
                    'translations' => [
                        'label' => [
                            'en' => 'Unsafe action',
                            'bn' => 'অনিরাপদ বোতাম',
                            'ar' => 'زر غير آمن',
                        ],
                    ],
                    'href' => $href,
                    'style' => 'primary',
                    'sort_order' => 5,
                ])
                ->assertSessionHasErrors('href');
        }

        $this->assertDatabaseMissing('home_hero_actions', ['label' => 'Unsafe action']);
    }
}
