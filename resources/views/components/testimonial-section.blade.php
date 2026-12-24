@props(['mobile' => false])

@php
    $testimonials = [
        [
            'name' => 'Dr. Tahmid Hasan',
            'title' => 'Vice Chancellor',
            'organization' => 'Dhaka University',
            'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=85',
            'quote' => 'CyberTech-এর পেশাদার approach ও বিশ্বস্ত সার্ভিস আমাদের institutional technology needs পূরণে সত্যিই গুরুত্বপূর্ণ ভূমিকা রেখেছে।',
        ],
        [
            'name' => 'Farhana Rahman',
            'title' => 'Managing Director',
            'organization' => 'Northstar Labs',
            'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=85',
            'quote' => 'দলটি আমাদের প্রয়োজন বুঝে দ্রুত এবং নিখুঁত solution দিয়েছে। Collaboration-এর অভিজ্ঞতা অত্যন্ত smooth ও professional।',
        ],
        [
            'name' => 'Arif Chowdhury',
            'title' => 'Chief Executive Officer',
            'organization' => 'Apex Digital',
            'image' => 'https://images.unsplash.com/photo-1566492031773-4f4e44671857?auto=format&fit=crop&w=900&q=85',
            'quote' => 'CyberTech-এর support, clarity এবং delivery quality আমাদের দীর্ঘমেয়াদি partnership-এর জন্য পূর্ণ বিশ্বাস তৈরি করেছে।',
        ],
        [
            'name' => 'Nusrat Jahan',
            'title' => 'Head of Partnerships',
            'organization' => 'Nova Commerce',
            'image' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=900&q=85',
            'quote' => 'প্রতিটি stage-এ timely communication এবং thoughtful execution ছিল। আমাদের team-এর জন্য এটি ছিল খুবই মূল্যবান collaboration।',
        ],
        [
            'name' => 'Tanvir Ahmed',
            'title' => 'Chief Technology Officer',
            'organization' => 'Vertex Solutions',
            'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=900&q=85',
            'quote' => 'Reliable technology, transparent process এবং strong technical support—CyberTech আমাদের জন্য একটি dependable partner।',
        ],
    ];
@endphp

<section @class([
    'mx-auto max-w-7xl',
    'px-4 pb-8 pt-7 md:hidden' => $mobile,
    'px-4 py-14 sm:px-6 lg:px-8 lg:py-20' => ! $mobile,
])>
    <div @class([
        'testimonial-showcase relative overflow-hidden border border-violet-200 bg-white shadow-[0_24px_70px_-45px_rgba(76,29,149,.55)]',
        'rounded-[2rem] p-5' => $mobile,
        'rounded-[2.5rem] p-7 sm:p-10' => ! $mobile,
    ]) data-testimonial-showcase>
        <div class="testimonial-orb testimonial-orb-one" aria-hidden="true"></div>
        <div class="testimonial-orb testimonial-orb-two" aria-hidden="true"></div>

        <div class="relative z-10">
            <div @class([
                'flex items-center gap-5',
                'flex-col text-center' => $mobile,
                'sm:items-end sm:justify-between sm:gap-8' => ! $mobile,
            ])>
                <div>
                    <h2 @class([
                        'mt-2 font-black tracking-tight text-slate-950',
                        'text-2xl' => $mobile,
                        'text-3xl sm:text-4xl' => ! $mobile,
                    ])>{{ __('What our partners say') }}</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">{{ __('Trusted leaders share their experience working with CyberTech.') }}</p>
                </div>

            </div>

            <div @class([
                'mt-7 grid items-stretch gap-5',
                'grid-cols-1' => $mobile,
                'lg:grid-cols-1' => ! $mobile,
            ])>
                <article class="testimonial-quote-card relative overflow-hidden rounded-[1.8rem] bg-slate-950 p-6 text-white sm:p-8">
                    <span class="absolute end-5 top-2 text-[8rem] leading-none text-white/5" aria-hidden="true">“</span>
                    <div class="relative">
                        <div class="flex items-center gap-1 text-amber-300" aria-label="5 stars">
                            @for ($star = 0; $star < 5; $star++)
                                <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2.8 2.8 5.7 6.3.9-4.5 4.4 1.1 6.2-5.7-3-5.7 3 1.1-6.2-4.5-4.4 6.3-.9L12 2.8Z"/></svg>
                            @endfor
                        </div>
                        <blockquote class="mt-5 text-lg font-bold leading-8 text-slate-100 sm:text-xl" data-testimonial-quote>{{ $testimonials[0]['quote'] }}</blockquote>
                        <div class="mt-7 flex items-center gap-3 border-t border-white/10 pt-5">
                            <img class="size-12 shrink-0 rounded-full object-cover ring-2 ring-white/15" src="{{ $testimonials[0]['image'] }}" alt="{{ $testimonials[0]['name'] }}" data-testimonial-image>
                            <span>
                                <span class="block font-black" data-testimonial-name>{{ $testimonials[0]['name'] }}</span>
                                <span class="mt-1 block text-xs text-violet-200" data-testimonial-title>{{ $testimonials[0]['title'] }} · {{ $testimonials[0]['organization'] }}</span>
                            </span>
                        </div>
                    </div>
                </article>

            </div>

            <div @class([
                'mt-5 flex gap-3 overflow-x-auto pb-2',
                'justify-start' => $mobile,
                'sm:justify-center' => ! $mobile,
            ])>
                @foreach ($testimonials as $index => $testimonial)
                    <button @class([
                        'testimonial-option flex shrink-0 items-center gap-3 rounded-2xl border border-violet-100 bg-white px-3 py-2.5 text-start transition',
                        'data-[active=true]:border-violet-500 data-[active=true]:bg-violet-50',
                    ]) type="button" data-testimonial-option="{{ $index }}" data-active="{{ $index === 0 ? 'true' : 'false' }}" data-name="{{ $testimonial['name'] }}" data-title="{{ $testimonial['title'] }}" data-organization="{{ $testimonial['organization'] }}" data-image="{{ $testimonial['image'] }}" data-quote="{{ $testimonial['quote'] }}">
                        <img class="size-10 rounded-xl object-cover" src="{{ $testimonial['image'] }}" alt="{{ $testimonial['name'] }}">
                        <span class="min-w-0">
                            <span class="block whitespace-nowrap text-xs font-black text-slate-900">{{ $testimonial['name'] }}</span>
                            <span class="mt-1 block max-w-28 truncate text-[10px] font-semibold text-slate-400">{{ $testimonial['organization'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>

            <div class="mt-4 h-1 overflow-hidden rounded-full bg-violet-100">
                <div class="testimonial-progress h-full w-0 rounded-full bg-violet-600" data-testimonial-progress></div>
            </div>
        </div>
    </div>
</section>
