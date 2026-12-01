@php
    use App\Enums\SessionBookingCategory;
    $bookingPrograms = $bookingPrograms ?? collect();
    $openBookingModal = $errors->any() && old('_form') === 'session_booking';
@endphp

<div
    id="booking-modal"
    class="{{ $openBookingModal ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-end justify-center overflow-hidden bg-ink/55 p-0 backdrop-blur-[2px] sm:items-center sm:p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="booking-modal-title"
>
    <div class="booking-panel mx-auto w-full sm:w-[min(100%,36rem)]">
        <div class="flex shrink-0 items-center justify-between gap-3 border-b border-gold-200/80 bg-gradient-to-r from-gold-50 via-white to-gold-50 px-4 py-3 sm:px-5">
            <div class="min-w-0">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-600">Mind Training</p>
                <h2 id="booking-modal-title" class="font-display text-xl text-ink sm:text-2xl">Book a Session</h2>
            </div>
            <button type="button" class="js-close-booking-modal inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-gold-200 text-ink-soft transition hover:border-gold-400 hover:bg-gold-100 hover:text-ink" aria-label="Close booking form">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('bookings.store') }}" class="booking-form-compact">
            @csrf
            <input type="hidden" name="_form" value="session_booking">

            @if ($errors->any() && old('_form') === 'session_booking')
                <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700 sm:col-span-2">
                    <ul class="list-disc space-y-0.5 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="label-field" for="booking-name">Name</label>
                <input id="booking-name" type="text" name="name" value="{{ old('_form') === 'session_booking' ? old('name') : '' }}" class="input-field border-gold-200 focus:border-gold-500 focus:ring-gold-100" required maxlength="120" autocomplete="name">
            </div>

            <div>
                <label class="label-field" for="booking-email">Email</label>
                <input id="booking-email" type="email" name="email" value="{{ old('_form') === 'session_booking' ? old('email') : '' }}" class="input-field border-gold-200 focus:border-gold-500 focus:ring-gold-100" required maxlength="150" autocomplete="email">
            </div>

            <div>
                <label class="label-field" for="booking-category">Category</label>
                <select id="booking-category" name="category" class="input-field select-field border-gold-200 focus:border-gold-500 focus:ring-gold-100" required>
                    <option value="">Select category</option>
                    @foreach (SessionBookingCategory::cases() as $category)
                        <option value="{{ $category->value }}" @selected(old('_form') === 'session_booking' && old('category') === $category->value)>
                            {{ $category->value }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label-field" for="booking-program">Program</label>
                <select id="booking-program" name="service_id" class="input-field select-field border-gold-200 focus:border-gold-500 focus:ring-gold-100" required>
                    <option value="">Select program</option>
                    @foreach ($bookingPrograms as $program)
                        <option value="{{ $program->id }}" @selected(old('_form') === 'session_booking' && (string) old('service_id') === (string) $program->id)>
                            {{ $program->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="label-field" for="booking-message">Message</label>
                <textarea id="booking-message" name="message" rows="2" class="input-field min-h-[4.5rem] resize-none border-gold-200 focus:border-gold-500 focus:ring-gold-100" required maxlength="2000" placeholder="Goals, timing, or team size…">{{ old('_form') === 'session_booking' ? old('message') : '' }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-2 pt-1 sm:col-span-2 sm:flex-row sm:justify-end sm:gap-3">
                <button type="button" class="js-close-booking-modal btn-outline w-full cursor-pointer py-2.5 sm:w-auto">Cancel</button>
                <button type="submit" class="btn-gold w-full cursor-pointer py-2.5 sm:w-auto">Submit Booking</button>
            </div>
        </form>
    </div>
</div>
