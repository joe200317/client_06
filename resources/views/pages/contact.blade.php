@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Contact Mind Training to book a session, ask about corporate programs, or begin your mind wellness journey.')

@section('content')
@include('partials.page-hero', [
    'title' => 'Contact Us',
    'subtitle' => 'Tell us your goals — we will recommend the right program for you or your organization.',
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-10 lg:grid-cols-5">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-line bg-canvas p-6">
                <h2 class="font-display text-2xl text-ink">Get in touch</h2>
                <div class="mt-6 space-y-4 text-sm text-ink-soft">
                    <p><span class="font-semibold text-ink">Address</span><br>Pune, Maharashtra, India</p>
                    <p><span class="font-semibold text-ink">Phone</span><br><a href="tel:+919876543210" class="hover:text-gold-700">+91 98765 43210</a></p>
                    <p><span class="font-semibold text-ink">Email</span><br><a href="mailto:hello@mindtraining.in" class="hover:text-gold-700">hello@mindtraining.in</a></p>
                    <p><span class="font-semibold text-ink">Hours</span><br>Mon – Sat, 10:00 AM – 6:00 PM</p>
                </div>
            </div>
            <div class="overflow-hidden rounded-xl border border-line">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80" alt="Consultation space" class="aspect-[16/10] w-full object-cover">
            </div>
        </div>

        <div class="rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8 lg:col-span-3">
            <h2 class="font-display text-2xl text-ink">Send a message</h2>
            <p class="mt-2 text-sm text-ink-soft">We typically respond within one business day.</p>

            @if (session('success'))
                <div class="mt-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="mt-7 grid gap-5 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="label-field" for="name">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" class="input-field" required>
                </div>
                <div>
                    <label class="label-field" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="input-field" required>
                </div>
                <div>
                    <label class="label-field" for="mobile">Mobile</label>
                    <input id="mobile" name="mobile" type="text" value="{{ old('mobile') }}" class="input-field">
                </div>
                <div>
                    <label class="label-field" for="program">Select Program</label>
                    <select id="program" name="program" class="input-field">
                        <option value="">Choose a program</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->title }}" @selected(old('program') === $service->title)>{{ $service->title }}</option>
                        @endforeach
                        <option value="General Inquiry" @selected(old('program') === 'General Inquiry')>General Inquiry</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="label-field" for="message">Message</label>
                    <textarea id="message" name="message" rows="5" class="input-field" required>{{ old('message') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn-gold">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
