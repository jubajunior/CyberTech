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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('title', 120);
            $table->string('organization', 120);
            $table->string('image_url', 2048);
            $table->text('quote');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $testimonials = [
            [
                'Dr. Tahmid Hasan',
                'Vice Chancellor',
                'Dhaka University',
                'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=85',
                'CyberTech-এর পেশাদার approach ও বিশ্বস্ত সার্ভিস আমাদের institutional technology needs পূরণে সত্যিই গুরুত্বপূর্ণ ভূমিকা রেখেছে।',
            ],
            [
                'Farhana Rahman',
                'Managing Director',
                'Northstar Labs',
                'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=85',
                'দলটি আমাদের প্রয়োজন বুঝে দ্রুত এবং নিখুঁত solution দিয়েছে। Collaboration-এর অভিজ্ঞতা অত্যন্ত smooth ও professional।',
            ],
            [
                'Arif Chowdhury',
                'Chief Executive Officer',
                'Apex Digital',
                'https://images.unsplash.com/photo-1566492031773-4f4e44671857?auto=format&fit=crop&w=900&q=85',
                'CyberTech-এর support, clarity এবং delivery quality আমাদের দীর্ঘমেয়াদি partnership-এর জন্য পূর্ণ বিশ্বাস তৈরি করেছে।',
            ],
            [
                'Nusrat Jahan',
                'Head of Partnerships',
                'Nova Commerce',
                'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=900&q=85',
                'প্রতিটি stage-এ timely communication এবং thoughtful execution ছিল। আমাদের team-এর জন্য এটি ছিল খুবই মূল্যবান collaboration।',
            ],
            [
                'Tanvir Ahmed',
                'Chief Technology Officer',
                'Vertex Solutions',
                'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=85',
                'Reliable technology, transparent process এবং strong technical support—CyberTech আমাদের জন্য একটি dependable partner।',
            ],
        ];

        foreach ($testimonials as $sortOrder => [$name, $title, $organization, $imageUrl, $quote]) {
            DB::table('testimonials')->insert([
                'name' => $name,
                'title' => $title,
                'organization' => $organization,
                'image_url' => $imageUrl,
                'quote' => $quote,
                'sort_order' => $sortOrder,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
