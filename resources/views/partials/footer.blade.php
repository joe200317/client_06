<footer class="border-t border-line bg-ink text-stone-300">
    <div class="container-site grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2 lg:col-span-1">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-gold-300">
                    @include('partials.lotus-icon', ['class' => 'h-4 w-4'])
                </span>
                <div>
                    <p class="font-semibold text-white">Anand Vinod Dhumal</p>
                    <p class="text-[10px] uppercase tracking-[0.16em] text-gold-400">Mind Trainer · Mentor · Author · Coach</p>
                </div>
            </div>
            <p class="mt-4 max-w-xs text-sm leading-relaxed text-stone-400">
                Practical learning for a stronger mindset, better skills and meaningful growth.
            </p>
            <p class="mt-4 text-xs leading-relaxed text-stone-500">
                Mind Training · Mentoring · Communication · Sales and Marketing · Leadership · Youth Development
            </p>
        </div>

        <div>
            <p class="text-sm font-semibold text-white">Useful links</p>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="{{ route('about') }}" class="hover:text-gold-300">About Anand</a></li>
                <li><a href="{{ route('services') }}" class="hover:text-gold-300">Programs</a></li>
                <li><a href="{{ route('mission-vision') }}" class="hover:text-gold-300">Mission &amp; Vision</a></li>
                <li><a href="{{ route('books') }}" class="hover:text-gold-300">Books</a></li>
                <li><a href="{{ route('blogs') }}" class="hover:text-gold-300">Blog</a></li>
            </ul>
        </div>

        <div>
            <p class="text-sm font-semibold text-white">Explore</p>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="{{ route('services') }}" class="hover:text-gold-300">Enquire About a Program</a></li>
                <li><a href="{{ route('gallery') }}" class="hover:text-gold-300">Gallery</a></li>
                <li><a href="{{ route('testimonials') }}" class="hover:text-gold-300">Testimonials</a></li>
                <li><a href="{{ route('mission-vision') }}" class="hover:text-gold-300">Anandvan Foundation</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-gold-300">Contact</a></li>
            </ul>
        </div>

        <div>
            <p class="text-sm font-semibold text-white">Contact</p>
            <ul class="mt-4 space-y-2 text-sm">
                <li>Wafgaon / Peth, Pune, Maharashtra, India</li>
                <li><a href="mailto:hello@mindtraining.in" class="hover:text-gold-300">hello@mindtraining.in</a></li>
            </ul>
            <button type="button" class="js-open-booking-modal btn-gold mt-5 py-2.5">Book a Session</button>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-2 py-5 text-xs text-stone-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Anand Vinod Dhumal. All rights reserved.</p>
            <p>Practical learning for everyday growth.</p>
        </div>
    </div>
</footer>
