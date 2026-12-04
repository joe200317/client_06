@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Contact Mind Training to book a session, ask about corporate programs, or begin your mind wellness journey.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Contact',
    'title' => 'Discuss Your Learning Needs',
    'subtitle' => 'Whether you are seeking personal guidance, planning a student programme or arranging training for your team, share your goals with us. Tell us about your needs so we can discuss a suitable way forward.',
    'image' => asset('images/static/contact-banner.jpg'),
    'imageAlt' => 'Contact Anand Vinod Dhumal',
    'objectPosition' => 'object-[68%_center]',
])

{{-- Small strip above main --}}
<section class="relative overflow-hidden border-b border-gold-100 bg-gradient-to-r from-gold-50 via-white to-gold-100/50 py-7 sm:py-8">
    <div class="container-site relative grid gap-3 sm:grid-cols-3">
        @foreach ([
            ['Reply time', 'Usually within 1 business day'],
            ['Formats', '1-to-1 & corporate programs'],
            ['Location', 'Pune · Online sessions available'],
        ] as [$title, $text])
            <div class="rounded-xl border border-gold-100 bg-white/90 px-4 py-3 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-gold-600">{{ $title }}</p>
                <p class="mt-1 text-sm text-ink-soft">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="section-pad relative overflow-hidden bg-white/80">
    <div class="pointer-events-none absolute -left-10 top-8 h-40 w-40 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-8 bottom-6 h-36 w-36 rounded-full bg-gold-200/40 blur-3xl" aria-hidden="true"></div>

    <div class="container-site relative grid items-start gap-6 lg:grid-cols-5 lg:gap-7">
        <div class="space-y-5 lg:col-span-2">
            <div class="relative overflow-hidden rounded-2xl border border-gold-200 bg-gradient-to-br from-gold-50 via-white to-gold-100/60 p-5 shadow-sm sm:p-6">
                <span class="pointer-events-none absolute -right-3 -top-3 text-gold-300/40" aria-hidden="true">
                    @include('partials.lotus-icon', ['class' => 'h-16 w-16'])
                </span>
                <p class="eyebrow">Reach us</p>
                <h2 class="font-display text-2xl text-ink">Get in <span class="text-gradient-gold">touch</span></h2>
                <div class="mt-5 space-y-3.5 text-sm text-ink-soft">
                    <p class="rounded-xl border border-gold-100 bg-white/80 px-3.5 py-3">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gold-600">Address</span>
                        <span class="mt-1 block text-ink">Pune, Maharashtra, India</span>
                    </p>
                    <p class="rounded-xl border border-gold-100 bg-white/80 px-3.5 py-3">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gold-600">Phone</span>
                        <a href="tel:+919876543210" class="mt-1 block text-ink hover:text-gold-700">+91 98226 10393</a>
                    </p>
                    <p class="rounded-xl border border-gold-100 bg-white/80 px-3.5 py-3">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gold-600">Email</span>
                        <a href="mailto:anand140580@gmail.com" class="mt-1 block text-ink hover:text-gold-700">anand140580@gmail.com</a>
                    </p>
                    <p class="rounded-xl border border-gold-100 bg-white/80 px-3.5 py-3">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gold-600">Hours</span>
                        <span class="mt-1 block text-ink">Mon – Sat, 10:00 AM – 6:00 PM</span>
                    </p>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[1.75rem] border border-gold-200 shadow-md shadow-gold-200/40">
                <img
                    src="{{ asset('images/static/contact-side.jpg') }}"
                    alt="Journaling by the mountains — Mind Training contact"
                    class="aspect-[5/4] w-full object-cover object-[55%_center]"
                    loading="lazy"
                >
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-gold-900/75 to-transparent p-4">
                    <p class="font-display text-base text-gold-50">We’re ready when you are.</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-5 self-start lg:col-span-3">
            <div class="relative overflow-hidden rounded-2xl border border-gold-200 bg-gradient-to-b from-gold-50/80 via-white to-white p-5 shadow-sm sm:p-6 lg:p-7">
                <div class="mb-1 flex items-center gap-2">
                    <span class="h-px w-7 bg-gradient-to-r from-gold-500 to-transparent" aria-hidden="true"></span>
                    <p class="eyebrow mb-0">Message</p>
                </div>
                <h2 class="font-display text-2xl text-ink">Send a <span class="text-gradient-gold">message</span></h2>
                <p class="mt-2 text-sm text-ink-soft">We typically respond within one business day.</p>

                @if (session('success'))
                    <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="mt-5 grid gap-3.5 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label class="label-field" for="name">Full Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="input-field border-gold-200 focus:border-gold-500 focus:ring-gold-100" required>
                    </div>
                    <div>
                        <label class="label-field" for="mobile">Phone Number</label>
                        <input id="mobile" name="mobile" type="text" value="{{ old('mobile') }}" class="input-field border-gold-200 focus:border-gold-500 focus:ring-gold-100">
                    </div>
                    <div>
                        <label class="label-field" for="email">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="input-field border-gold-200 focus:border-gold-500 focus:ring-gold-100" required>
                    </div>
                    <div>
                        <label class="label-field" for="organization">School, College or Organisation</label>
                        <input id="organization" name="organization" type="text" value="{{ old('organization') }}" class="input-field border-gold-200 focus:border-gold-500 focus:ring-gold-100">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label-field" for="program">Program of Interest</label>
                        <select id="program" name="program" class="input-field select-field border-gold-200 focus:border-gold-500 focus:ring-gold-100">
                            <option value="">Choose a program</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->title }}" @selected(old('program') === $service->title)>{{ $service->title }}</option>
                            @endforeach
                            <option value="Book Enquiry" @selected(old('program') === 'Book Enquiry')>Book Enquiry</option>
                            <option value="Anandvan Foundation" @selected(old('program') === 'Anandvan Foundation')>Anandvan Foundation</option>
                            <option value="General Inquiry" @selected(old('program') === 'General Inquiry')>General Inquiry</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label-field" for="message">Your Message</label>
                        <textarea id="message" name="message" rows="4" class="input-field border-gold-200 focus:border-gold-500 focus:ring-gold-100" required>{{ old('message') }}</textarea>
                    </div>
                    <div class="sm:col-span-2 pt-1">
                        <button type="submit" class="btn-gold w-full sm:w-auto">Send an Enquiry</button>
                    </div>
                </form>
            </div>

            {{-- Fills space beside the image card --}}
            <div class="relative overflow-hidden rounded-2xl border border-gold-200 bg-gradient-to-br from-gold-100/80 via-white to-gold-50 p-5 shadow-sm">
                <span class="pointer-events-none absolute -right-2 top-3 text-gold-300/35" aria-hidden="true">
                    @include('partials.lotus-icon', ['class' => 'h-12 w-12'])
                </span>
                <div class="pointer-events-none absolute bottom-3 left-4 h-10 w-10 rounded-full border border-gold-300/40" aria-hidden="true"></div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-gold-600">What to expect</p>
                <h3 class="mt-2 font-display text-xl text-ink">A calm, clear <span class="text-gradient-gold">next step</span></h3>
                <ul class="mt-4 space-y-2.5 text-sm text-ink-soft">
                    <li class="flex gap-2.5">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold-500" aria-hidden="true"></span>
                        We’ll review your goals and recommend the right format.
                    </li>
                    <li class="flex gap-2.5">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold-500" aria-hidden="true"></span>
                        1-to-1 coaching or corporate workshops — based on your needs.
                    </li>
                    <li class="flex gap-2.5">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold-500" aria-hidden="true"></span>
                        No pressure — just a practical path toward clearer leadership.
                    </li>
                </ul>
                <a href="{{ route('mission-vision') }}" class="mt-4 inline-flex text-sm font-semibold text-gold-700 transition hover:text-gold-800">
                    Read our Mission & Vision →
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Small section below --}}
<section class="relative overflow-hidden bg-gradient-to-b from-gold-50 to-white py-9 sm:py-10">
    <div class="container-site relative grid items-center gap-5 lg:grid-cols-2">
        <div>
            <p class="eyebrow">Prefer a call?</p>
            <h2 class="font-display text-xl text-ink sm:text-2xl">Book a session in <span class="text-gradient-gold">one step</span></h2>
            <p class="mt-2 text-sm text-ink-soft">Skip the form and request a discovery conversation directly.</p>
        </div>
        @include('partials.discovery-cta', [
            'eyebrow' => 'Quick start',
            'title' => 'Book a discovery session',
            'text' => 'Share your goals and we’ll guide you to the right Mind Training path.',
            'showContact' => false,
            'class' => 'w-full max-w-none',
        ])
    </div>
</section>
@endsection
