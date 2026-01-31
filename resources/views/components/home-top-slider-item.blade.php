<div class="swiper-slide">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="grid items-center ">
            <div>
                <p class="text-xl sm:text-5xl font-bold leading-relaxed mb-3 text-cyan-500">{{ $title }}</p>
                <h2 class="text-base sm:text-lg mt-5 mb-10">{{ $description }}</h2>
                <div class="flex md:justify-start sm:justify-between gap-3">
                    {{ $slot }}
                    <x-home-contact-button />
                </div>
            </div>
        </div>
        <div>
            <img class="rounded-xl object-contain w-full h-[150px] sm:h-[400px]" src="{{ storage_url($image) }}" alt="Carousel 1" />
        </div>
    </div>
</div>