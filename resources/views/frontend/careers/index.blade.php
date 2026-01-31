@extends('frontend.layouts.app')
@section('title', 'Job Opennings')
@section('content')

<main>
    <section>
        <div class="text-center mb-5 mt-10">
            <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl">
                Life at <span class="animated_text">Spinner Tech</span>
                <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
            </h1>
        </div>

        <div class="w-11/12 max-w-3xl mx-auto text-center text-[15px] mb-4">
            <p>
                At Spinner Tech, life is fast-paced and exciting. As a software
                company, our team is always pushing the boundaries of what&apos;s
                possible with technology, and that means there&apos;s never a dull
                moment. Whether you&apos;re a developer working on the latest
                cutting-edge software, a marketer crafting the perfect message for our
                products, or a project manager juggling multiple priorities at once,
                you&apos;ll always be challenged and engaged.
            </p>
        </div>
        <!--gallery  -->
        <div class="overflow-hidden text-neutral-700">
            <div class="container mx-auto px-5 py-2 lg:px-32">
                <div class="-m-1 flex flex-wrap md:-m-2">
                    <div class="flex w-1/2 flex-wrap">
                        <div class="w-1/2 p-1 md:p-2">
                            <img alt="gallery" class="block h-full max-h-48 w-full rounded-lg object-cover object-center wow fadeInUp" src="{{asset('frontend/assets/images/people1.jpg')}}" />
                        </div>
                        <div class="w-1/2 p-1 md:p-2">
                            <img alt="gallery" class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp" data-wow-delay=".2s" src="{{asset('frontend/assets/images/people2.jpg')}}" />
                        </div>
                        <div class="w-full p-1 md:p-2">
                            <img alt="gallery" class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp" data-wow-delay=".3s" src="{{asset('frontend/assets/images/carouselone.jpg')}}" />
                        </div>
                    </div>
                    <div class="flex w-1/2 flex-wrap">
                        <div class="w-full p-1 md:p-2">
                            <img alt="gallery" class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp" data-wow-delay=".4s" src="{{asset('frontend/assets/images/carouselone.jpg')}}" />
                        </div>
                        <div class="w-1/2 p-1 md:p-2">
                            <img alt="gallery" class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp" data-wow-delay=".5s" src="{{asset('frontend/assets/images/people4.jpg')}}" />
                        </div>
                        <div class="w-1/2 p-1 md:p-2">
                            <img alt="gallery" class="block h-full max-h-48 w-full rounded-lg object-cover object-center wow fadeInUp" data-wow-delay=".6s" src="{{asset('frontend/assets/images/carouselone.jpg')}}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="text-center mb-5 mt-10">
            <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl capitalize">
                Join <span class="animated_text">us today</span>
                <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
            </h1>
        </div>

        <div class="max-w-6xl w-11/12 mx-auto my-5">
            @forelse($jobs as $job)
            <div class="flex flex-col sm:flex-row items-center gap-4 md:gap-12 justify-around border border-gray-300 mb-4 p-3 rounded">
                <div>
                    <h1 class="text-xl w-full text-center sm:text-start font-semibold">{{ $job->title }}</h1>
                    <p class="text-center sm:text-start text-sm mt-2">{{ $job->short_description }}</p>
                    <div class="flex justify-center sm:justify-start items-center my-2 gap-2">
                        <span class="px-3 py-1 text-xs font-medium bg-green-200 text-green-500 rounded">
                            {{ $job->employment_status }}
                        </span>
                        <span class="px-3 py-1 text-xs font-medium bg-green-200 text-green-500 rounded">
                            {{ $job->work_environment }}
                        </span>
                    </div>
                </div>

                <a href="{{route('careers.show', $job->slug) }}" class="group relative w-40 py-1 overflow-hidden text-[13px] font-semibold rounded-lg bg-gradient-to-r from-[#0c386f] to-[#0f54a8] text-lg text-center shadow">
                    <div class="absolute inset-0 w-0 bg-gradient-to-r to-[#1c9ad7] from-[#0a6ea0] transition-all duration-[250ms] ease-out group-hover:w-full">
                    </div>
                    <span class="relative text-white text-base">Apply</span>
                </a>
            </div>
            @empty
            <h2 style="text-align: center;">No current Jobs</h2>
            @endforelse

        </div>
    </section>
    <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">
        <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?" class="scl_link whatsapp_link" target="_blank">
            <img src="{{asset('frontend/assets/images/whatsapp.png')}}" alt="" class="w-[45px]" />
        </a>
        <a href="tg://resolve?domain=spinnertechbd" target="_blank">
            <img src="{{asset('frontend/assets/images/telegram.png')}}" alt="" class="w-[45px]" />
        </a>
        <a href="https://m.me/spinnertechlimited" target="_blank">
            <img src="{{asset('frontend/assets/images/messenger.png')}}" alt="" class="w-[45px]" />
        </a>
    </div>
</main>
@endsection