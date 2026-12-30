<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    public const ABOUT_PAGE_FIELDS = [
        'eyebrow' => ['label' => 'About page eyebrow', 'max' => 80, 'type' => 'text'],
        'title' => ['label' => 'About page title', 'max' => 180, 'type' => 'text'],
        'intro' => ['label' => 'About page introduction', 'max' => 1200, 'type' => 'textarea'],
        'story_title' => ['label' => 'Our story heading', 'max' => 180, 'type' => 'text'],
        'story' => ['label' => 'Our story', 'max' => 3000, 'type' => 'textarea'],
        'mission_title' => ['label' => 'Mission heading', 'max' => 120, 'type' => 'text'],
        'mission' => ['label' => 'Mission description', 'max' => 1000, 'type' => 'textarea'],
        'vision_title' => ['label' => 'Vision heading', 'max' => 120, 'type' => 'text'],
        'vision' => ['label' => 'Vision description', 'max' => 1000, 'type' => 'textarea'],
        'values_title' => ['label' => 'Values section heading', 'max' => 180, 'type' => 'text'],
        'value_1_title' => ['label' => 'First value heading', 'max' => 120, 'type' => 'text'],
        'value_1_text' => ['label' => 'First value description', 'max' => 500, 'type' => 'textarea'],
        'value_2_title' => ['label' => 'Second value heading', 'max' => 120, 'type' => 'text'],
        'value_2_text' => ['label' => 'Second value description', 'max' => 500, 'type' => 'textarea'],
        'value_3_title' => ['label' => 'Third value heading', 'max' => 120, 'type' => 'text'],
        'value_3_text' => ['label' => 'Third value description', 'max' => 500, 'type' => 'textarea'],
    ];

    protected $fillable = [
        'whatsapp_number',
        'telegram_username',
        'support_email',
        'about_page',
    ];

    protected function casts(): array
    {
        return [
            'about_page' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function aboutPageDefaults(): array
    {
        return [
            'eyebrow' => [
                'en' => 'ABOUT CYBERTECH',
                'bn' => 'আমাদের পরিচয়',
                'ar' => 'عن سايبرتك',
            ],
            'title' => [
                'en' => 'Technology that makes everyday life better.',
                'bn' => 'CyberTech সম্পর্কে',
                'ar' => 'تقنية تجعل الحياة اليومية أفضل.',
            ],
            'intro' => [
                'en' => 'We bring thoughtfully selected technology, helpful guidance, and dependable support together in one friendly place.',
                'bn' => 'বাছাই করা প্রযুক্তি, সহায়ক পরামর্শ এবং নির্ভরযোগ্য সেবা—সবকিছু সহজ ও স্বচ্ছভাবে এক জায়গায় পৌঁছে দেওয়াই আমাদের লক্ষ্য।',
                'ar' => 'نجمع بين التقنية المختارة بعناية والإرشاد المفيد والدعم الموثوق في مكان واحد.',
            ],
            'story_title' => [
                'en' => 'Good technology should feel simple.',
                'bn' => 'প্রযুক্তি হোক সহজ ও নির্ভরযোগ্য',
                'ar' => 'يجب أن تكون التقنية سهلة وموثوقة.',
            ],
            'story' => [
                'en' => 'Choosing a device should be exciting, not confusing. CyberTech brings together useful products and clear information so customers can find technology that fits their needs, their work, and their everyday life.',
                'bn' => 'নতুন কোনো ডিভাইস বেছে নেওয়া আনন্দের হওয়া উচিত, বিভ্রান্তির নয়। তাই দরকারি পণ্য ও পরিষ্কার তথ্য একসঙ্গে সাজাই, যেন প্রত্যেকে নিজের কাজ, পছন্দ ও দৈনন্দিন জীবনের সঙ্গে মানানসই প্রযুক্তি খুঁজে পান।',
                'ar' => 'اختيار جهاز جديد يجب أن يكون تجربة ممتعة لا مربكة. لذلك نجمع المنتجات المفيدة والمعلومات الواضحة لمساعدة الجميع على اختيار ما يناسب احتياجاتهم وعملهم وحياتهم اليومية.',
            ],
            'mission_title' => [
                'en' => 'Our mission',
                'bn' => 'আমাদের লক্ষ্য',
                'ar' => 'مهمتنا',
            ],
            'mission' => [
                'en' => 'Make useful technology easier to discover, understand, and enjoy with a considered catalog and service people can count on.',
                'bn' => 'যত্ন করে সাজানো পণ্য এবং ভরসাযোগ্য সেবার মাধ্যমে প্রয়োজনীয় প্রযুক্তি খুঁজে পাওয়া, বোঝা ও ব্যবহার করা সহজ করা।',
                'ar' => 'تسهيل اكتشاف التقنية المفيدة وفهمها والاستمتاع بها من خلال منتجات مختارة وخدمة جديرة بالثقة.',
            ],
            'vision_title' => [
                'en' => 'Our vision',
                'bn' => 'আমাদের স্বপ্ন',
                'ar' => 'رؤيتنا',
            ],
            'vision' => [
                'en' => 'Build a trusted technology destination where every customer feels informed, supported, and confident in what they choose.',
                'bn' => 'এমন একটি বিশ্বস্ত প্রযুক্তি গন্তব্য তৈরি করা, যেখানে প্রত্যেক ক্রেতা সঠিক তথ্য, আন্তরিক সহায়তা ও আত্মবিশ্বাস নিয়ে পছন্দ করতে পারেন।',
                'ar' => 'بناء وجهة تقنية موثوقة يشعر فيها كل عميل بالاطلاع والدعم والثقة في اختياراته.',
            ],
            'values_title' => [
                'en' => 'What you can expect from us',
                'bn' => 'আমাদের কাছ থেকে যা পাবেন',
                'ar' => 'ما الذي تتوقعه منا',
            ],
            'value_1_title' => [
                'en' => 'Thoughtful selection',
                'bn' => 'যত্নে বাছাই',
                'ar' => 'اختيارات مدروسة',
            ],
            'value_1_text' => [
                'en' => 'A practical range of devices and accessories selected for quality, usefulness, and everyday value.',
                'bn' => 'গুণমান, ব্যবহারিকতা ও দৈনন্দিন প্রয়োজন বিবেচনায় বেছে নেওয়া ডিভাইস ও অ্যাক্সেসরিজ।',
                'ar' => 'مجموعة عملية من الأجهزة والإكسسوارات المختارة لجودتها وفائدتها وقيمتها اليومية.',
            ],
            'value_2_title' => [
                'en' => 'Clear information',
                'bn' => 'পরিষ্কার তথ্য',
                'ar' => 'معلومات واضحة',
            ],
            'value_2_text' => [
                'en' => 'Straightforward product details help you compare options and choose what works for you.',
                'bn' => 'সহজ ও স্পষ্ট পণ্যের বিবরণ আপনাকে তুলনা করে নিজের উপযোগী পণ্য বেছে নিতে সাহায্য করে।',
                'ar' => 'تفاصيل مباشرة تساعدك على مقارنة الخيارات واختيار ما يناسبك.',
            ],
            'value_3_title' => [
                'en' => 'Support that stays',
                'bn' => 'পাশে আছি',
                'ar' => 'دعم مستمر',
            ],
            'value_3_text' => [
                'en' => 'Our team is here to help with questions before and after your purchase.',
                'bn' => 'কেনার আগে বা পরে—আপনার প্রশ্নে সহায়তার জন্য আমাদের টিম পাশে আছে।',
                'ar' => 'فريقنا هنا لمساعدتك والإجابة عن أسئلتك قبل الشراء وبعده.',
            ],
        ];
    }

    public function aboutText(string $field, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $fallbackLocale = config('app.fallback_locale');
        $defaults = self::aboutPageDefaults()[$field] ?? [];
        $translations = $this->about_page[$field] ?? [];

        return (string) (
            $translations[$locale]
            ?? $translations[$fallbackLocale]
            ?? $defaults[$locale]
            ?? $defaults[$fallbackLocale]
            ?? ''
        );
    }
}
