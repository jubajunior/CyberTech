<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('home_heroes', function (Blueprint $table) {
            $table->json('translations')->nullable();
        });

        Schema::table('home_hero_actions', function (Blueprint $table) {
            $table->json('translations')->nullable();
        });

        Schema::table('home_hero_metrics', function (Blueprint $table) {
            $table->json('translations')->nullable();
        });

        $hero = DB::table('home_heroes')->where('id', 1)->first();
        $localizeExistingText = static function (?string $current, string $defaultBengali, string $english, string $arabic): array {
            if ($current === null || $current === '') {
                return array_fill_keys(['en', 'bn', 'ar'], '');
            }

            if ($current !== $defaultBengali) {
                return array_fill_keys(['en', 'bn', 'ar'], $current);
            }

            return ['en' => $english, 'bn' => $current, 'ar' => $arabic];
        };

        if ($hero !== null) {
            DB::table('home_heroes')->where('id', 1)->update([
                'translations' => json_encode([
                    'eyebrow' => $localizeExistingText($hero->eyebrow, 'নতুন কালেকশন ২০২৬', 'New Collection 2026', 'مجموعة جديدة ٢٠٢٦'),
                    'heading' => $localizeExistingText($hero->heading, 'আপনার পরের টেক', 'Your next tech', 'تقنيتك القادمة'),
                    'highlighted_heading' => $localizeExistingText($hero->highlighted_heading, 'এখানেই।', 'starts here.', 'تبدأ من هنا.'),
                    'description' => $localizeExistingText($hero->description, 'ল্যাপটপ, স্মার্টফোন ও গেমিং gear-এর বিশ্বস্ত নির্বাচনে পছন্দ করুন দারুণ অফার।', 'Discover great deals on trusted laptops, smartphones, and gaming gear.', 'اكتشف عروضًا رائعة على أجهزة الكمبيوتر المحمولة والهواتف الذكية ومعدات الألعاب الموثوقة.'),
                    'image_alt' => $localizeExistingText($hero->image_alt, 'Premium laptop setup', 'Premium laptop setup', 'إعداد كمبيوتر محمول مميز'),
                    'offer_label' => $localizeExistingText($hero->offer_label, 'আজকের ডিল', "Today's deal", 'عرض اليوم'),
                    'offer_text' => $localizeExistingText($hero->offer_text, '-20% OFF', '-20% OFF', 'خصم ٢٠٪'),
                ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        }

        foreach (DB::table('home_hero_actions')->orderBy('id')->get() as $action) {
            $translations = match ($action->label) {
                'কেনাকাটা শুরু করুন' => [
                    'en' => 'Start shopping',
                    'bn' => $action->label,
                    'ar' => 'ابدأ التسوق',
                ],
                'আজকের অফার' => [
                    'en' => "Today's offers",
                    'bn' => $action->label,
                    'ar' => 'عروض اليوم',
                ],
                default => array_fill_keys(['en', 'bn', 'ar'], $action->label),
            };

            DB::table('home_hero_actions')->where('id', $action->id)->update([
                'translations' => json_encode([
                    'label' => $translations,
                ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        }

        foreach (DB::table('home_hero_metrics')->orderBy('id')->get() as $metric) {
            $labelTranslations = match ($metric->label) {
                'পণ্য' => ['en' => 'Products', 'bn' => $metric->label, 'ar' => 'المنتجات'],
                'কাস্টমার রেটিং' => ['en' => 'Customer rating', 'bn' => $metric->label, 'ar' => 'تقييم العملاء'],
                'সাপোর্ট' => ['en' => 'Support', 'bn' => $metric->label, 'ar' => 'الدعم'],
                default => array_fill_keys(['en', 'bn', 'ar'], $metric->label),
            };

            DB::table('home_hero_metrics')->where('id', $metric->id)->update([
                'translations' => json_encode([
                    'value' => array_fill_keys(['en', 'bn', 'ar'], $metric->value),
                    'label' => $labelTranslations,
                ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_hero_metrics', function (Blueprint $table) {
            $table->dropColumn('translations');
        });

        Schema::table('home_hero_actions', function (Blueprint $table) {
            $table->dropColumn('translations');
        });

        Schema::table('home_heroes', function (Blueprint $table) {
            $table->dropColumn('translations');
        });
    }
};
