<?php
$settings = settings();
$addresses = App\Models\Address::get();
?>

<footer class="bg-[#04316bf6] text-[rgba(255,255,255,0.8)]">
    <div class="max-w-7xl w-11/12 mx-auto pt-10 pb-5 px-4 md:px-0 grid md:grid-cols-4 gap-8 md:gap-4">
        <div>
            <a href="/">
                <img src="{{ storage_url($settings->company_logo) }}" alt="{{ $settings->company_name }}" width="190" height="20" class="object-cover mb-4" />
            </a>
            <h2 class="mb-4 leading-relaxed">{{ $settings->footer_text }}</h2>
            <h2>&copy; {{ date('Y') }} {{ $settings->company_name }} <br /> All Rights Reserved.</h2>
        </div>
        <div>
            <h3 class="text-lg font-medium border-b inline-block mb-4">Address</h3>
            @foreach ($addresses as $address)
            <h3>{{ $address->title }}</h3>
            <p class="mb-4">{{ $address->street }}, {{ $address->district }} {{ $address->zip }}</p>
            @endforeach
        </div>
        <div>
            <h1 class="text-lg font-medium border-b inline-block mb-4">
                Contact
            </h1>
            <h2 class="mb-4">
                Official Contact: <br /> {{ $settings->phone }}
            </h2>
            <h2 class="overflow-x-auto">
                Email: <br /> {{ $settings->email }}
            </h2>
        </div>
        <div>
            <h1 class="text-lg font-medium border-b inline-block mb-4">
                Useful Links
            </h1>
            <h2 class="flex items-center gap-2 mb-1">
                <i class="fa-solid fa-arrow-right"></i>
                About Us
            </h2>
            <h2 class="flex items-center gap-2 mb-1">
                <i class="fa-solid fa-arrow-right"></i>
                Contact Us
            </h2>
            <h2 class="flex items-center gap-2 mb-1">
                <i class="fa-solid fa-arrow-right"></i>
                Blog
            </h2>
            <h2 class="flex items-center gap-2 mb-1">
                <i class="fa-solid fa-arrow-right"></i>
                Career
            </h2>
            <h2 class="flex items-center gap-2 mb-1">
                <i class="fa-solid fa-arrow-right"></i>
                <a href="{{ route('terms&conditions') }}">Terms & Conditions</a>
            </h2>
            <h2 class="flex items-center gap-2 mb-1">
                <i class="fa-solid fa-arrow-right"></i>
                <a href="{{ route('privacy&policy') }}">Privacy Policy</a>
            </h2>
        </div>
    </div>
    <div class="border-t border-t-[rgba(255,255,255,.5)] px-4 md:px-0">
        <div class="max-w-7xl w-11/12 mx-auto py-5 md:flex items-center justify-between">
            <div class="flex items-center gap-4 text-xl mb-4 md:mb-0">
                <div class="rounded-full hover:bg-[#3294f7] border border-[rgba(255,255,255,.5)] w-9 h-9 flex justify-center items-center cursor-pointer">
                    <i class="fa-brands fa-facebook-f"></i>
                </div>
                <div class="rounded-full hover:bg-[#fd4258] border border-[rgba(255,255,255,.5)] w-9 h-9 flex justify-center items-center cursor-pointer">
                    <i class="fa-brands fa-youtube"></i>
                </div>
                <div class="rounded-full hover:bg-[#188bff] border border-[rgba(255,255,255,.5)] w-9 h-9 flex justify-center items-center cursor-pointer">
                    <i class="fa-brands fa-linkedin-in"></i>
                </div>
                <div class="rounded-full hover:bg-[#ff5d8f] border border-[rgba(255,255,255,.5)] w-9 h-9 flex justify-center items-center cursor-pointer">
                    <i class="fa-brands fa-instagram"></i>
                </div>
                <div class="rounded-full hover:bg-[#00a5cf] border border-[rgba(255,255,255,.5)] w-9 h-9 flex justify-center items-center cursor-pointer">
                    <i class="fa-brands fa-twitter"></i>
                </div>
            </div>
            <div>
                Developed & Maintenance by <br /> {{ $settings->company_name }}
            </div>
        </div>
    </div>
</footer>