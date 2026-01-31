@foreach ($services as $service)
<a href="#" class="card_bg rounded-md px-[35px] py-[40px] wow fadeInDown bgChangeOnHover"
    data-wow-delay=".1s">
    <div class="relative">
        <!-- <img src="{{ asset('frontend/assets/images/software-development.webp') }}" alt="" class="w-[70px] mb-5" /> -->
        <img src="{{ $service->icon_path }}" alt="" class="w-[70px] mb-5" />
        <h3 class="font-semibold text-xl mb-3">{{ $service->title }}</h3>
        <p class="text-gray-600">{{ $service->description }}</p>
    </div>
</a>
@endforeach