@extends('frontend.layouts.app')
@section('title', 'Contact Us')
@section('content')

<section class="bg-white dark:bg-gray-900 mb-8">
    <div class="py-8 lg:py-8 px-4 mx-auto max-w-screen-md">
        <div class="text-center">
            <h1 class="text-2xl mb-8 font-bold relative inline-block text-[20px] sm:text-4xl capitalize">
                Contact <span class="animated_text">us</span>
                <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
            </h1>
        </div>
        <form action="{{ route('contact') }}" class="space-y-8 mb-5" method="POST">
            @CSRF
            <div>
                <x-form-label>Your email</x-form-label>
                <x-input type="email" name="email" placeholder="name@email.com" autocomplete="off" required></x-input>
            </div>
            <div>
                <x-form-label>Subject</x-form-label>
                <x-input type="text" name="subject" placeholder="Let us know how we can help you" autocomplete="off" required></x-input>
            </div>
            <div>
                <x-form-label>Message</x-form-label>
                <x-textarea name="message" placeholder="Leave a comment..." rows="6" required></x-textarea>
            </div>
            <x-button type="submit">Send message</x-button>
        </form>
        <x-flash-message/>
    </div>
</section>

@endsection