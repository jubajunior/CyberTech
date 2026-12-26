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
        Schema::create('home_heroes', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 120);
            $table->string('heading', 180);
            $table->string('highlighted_heading', 120);
            $table->text('description');
            $table->string('image_url', 2048);
            $table->string('image_alt', 180);
            $table->string('offer_label', 120)->nullable();
            $table->string('offer_text', 80)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('home_hero_actions', function (Blueprint $table) {
            $table->id();
            $table->string('label', 80);
            $table->string('href', 2048);
            $table->string('style', 20)->default('primary');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('home_hero_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('value', 40);
            $table->string('label', 80);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        DB::table('home_heroes')->insert([
            'id' => 1,
            'eyebrow' => 'নতুন কালেকশন ২০২৬',
            'heading' => 'আপনার পরের টেক',
            'highlighted_heading' => 'এখানেই।',
            'description' => 'ল্যাপটপ, স্মার্টফোন ও গেমিং gear-এর বিশ্বস্ত নির্বাচনে পছন্দ করুন দারুণ অফার।',
            'image_url' => 'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?auto=format&fit=crop&w=1200&q=90',
            'image_alt' => 'Premium laptop setup',
            'offer_label' => 'আজকের ডিল',
            'offer_text' => '-20% OFF',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('home_hero_actions')->insert([
            [
                'label' => 'কেনাকাটা শুরু করুন',
                'href' => '/products',
                'style' => 'primary',
                'sort_order' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'label' => 'আজকের অফার',
                'href' => '/#offers',
                'style' => 'secondary',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('home_hero_metrics')->insert([
            ['value' => '315+', 'label' => 'পণ্য', 'sort_order' => 0, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['value' => '4.9★', 'label' => 'কাস্টমার রেটিং', 'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['value' => '24/7', 'label' => 'সাপোর্ট', 'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_hero_metrics');
        Schema::dropIfExists('home_hero_actions');
        Schema::dropIfExists('home_heroes');
    }
};
