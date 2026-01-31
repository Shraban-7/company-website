@extends('frontend.layouts.app')
@section('title', 'Services')
@section('content')

<main>
    <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center" style="background: linear-gradient(160deg, rgba(63,93,125,1) 0%, rgba(68,68,68,1) 100%);">
        <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold" style="background: linear-gradient(181deg, #05162a, #000000a1)">
            {{ $informations->head_title ?? 'Service We Offer' }}
        </h1>
    </div>

    <!-- services we offer -->
    <section>
        <div class="text-center mb-10 mt-24 w-11/12 mx-auto">
            <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529] capitalize">
                @php
                if (isset($informations->main_title) && is_string($informations->main_title)) {
                $mainTitle = explode(' ', $informations->main_title);
                if (count($mainTitle) >= 8) {
                $part1 = $mainTitle[0] . ' ' . $mainTitle[1] . ' ' . $mainTitle[2] . ' ' . $mainTitle[3] . ' ';
                $partdesign = $mainTitle[4] . ' ' . $mainTitle[5] . ' ' . $mainTitle[6] . ' ';
                $part2 = $mainTitle[7];
                } else {
                $mainTitle = null; // Reset to null if the structure is unexpected
                }
                } else {
                $mainTitle = null; // If $informations->main_title doesn't exist or is not a string
                }
                @endphp

                @if ($mainTitle)
                {{ $part1 }}
                <br>
                {{ $partdesign }}
                <br>
                {{ $part2 }}
                @else
                Share your demand to<br />
                <span class="animated_text">Design any customized</span> Software
                @endif

            </h2>
            <p class="max-w-xl mx-auto mt-4">
                {{ $informations->main_descriptlion ?? '' }}
            </p>
        </div>

        <div id="services-container" class="w-11/12 max-w-6xl mx-auto mt-10 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($services as $service)
            <a href="{{ route('services.show', $service->id) }}" class="card_bg rounded-md px-[35px] py-[40px] wow fadeInDown bgChangeOnHover" data-wow-delay=".1s">
                <div class="relative">
                    <img src="{{'storage/service/icon/'. $service->icon }}" alt="" class="w-[70px] mb-5" />
                    <h3 class="font-semibold text-xl mb-3">{{ $service->title }}</h3>
                    <p class="text-gray-600">{{ $service->short_description }}</p>
                </div>
            </a>
            @endforeach
        </div>
        {{-- <button id="load-more-services" class="load-more-btn" data-type="service">Load More Schools</button> --}}
        @if (count($services)>6)
        <div class="text-center mb-2 mt-5 w-11/12 mx-auto">
            <p style="cursor: pointer" id="load-more-services" data-type="service" class="text-center text-green-500 load-more-btn">
                More <i class="fa-solid fa-angles-down pl-5"></i>
            </p>
        </div>
        @endif
    </section>
    <!-- services we offer end-->

    <!-- industry we serve -->
    <section class="py-[100px] mt-16 bg-gradient-to-tr from-[#CDEEEF] to-[#F2F2F3]">
        <div class="w-11/12 max-w-6xl mx-auto text-center">

            <h2 class="text-2xl sm:text-4xl font-bold mb-4">
                @php
                $industryTitle = isset($informations->industry_title) && is_string($informations->industry_title) ? explode(' ', $informations->industry_title) : [];
                $inPart = !empty($industryTitle) ? $industryTitle[0] : 'We Serve';
                $inDesign = count($industryTitle) > 1 ? implode(' ', array_slice($industryTitle, 1)) : 'Industry';
                @endphp
                <span class="animated_text">{{ $inDesign }}</span> {{ $inPart }}
            </h2>
            <p class="mb-8">
                {{ isset($informations->industry_description) && is_string($informations->industry_description) ? $informations->industry_description : '' }}
            </p>
            
            <div id='industries-container' class="grid grid-cols-2 md:grid-cols-5  gap-4  ">
                @foreach ($industries as $industry)
                <div class="bgChangeOnHover bg-white w-[165px] md:w-[200px] h-[155px] flex justify-center items-center gap-4 p-4 rounded flex-col wow fadeInDown span-col-1" data-wow-delay=".1s">
                    <div class="w-[60px] relative h-[60px] rounded-md bg-gradient-to-tr from-[#AAFFF1] to-[#BBFFCE] flex justify-center items-center">
                        <!-- <i class="fa-solid fa-microchip text-[#2FC755] text-4xl"></i> -->
                        <img src="{{asset('storage/service/industry/'. $industry->icon_path) }}" alt="" width="90px" height="90px">
                        {{-- <i>{{'storage/service/industry/'. $industry->icon_path }}</i> --}}
                    </div>
                    <p class="relative">{{ $industry->title }}</p>
                </div>
                @endforeach
            </div>
            @if (count($industries)>10)
            <div class="text-center mb-2 mt-5 w-11/12 mx-auto">
                <p style="cursor: pointer" id="load-more-services" class="text-center text-green-500 load-more-btn" data-type="industry">
                    More <i class="fa-solid fa-angles-down pl-5"></i>
                </p>
            </div>
            @endif
        </div>
    </section>
    <!-- industry we serve end-->

    {{-- Out Clients --}}
    <section class="pt-10 pb-12">
        <div class="w-11/12 max-w-7xl mx-auto">
            <!--------- Title ------------>
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                    Our <span class="animated_text">Clients</span>
                    <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                </h1>
            </div>

            <p class="max-w-3xl mx-auto text-base text-center text-gray-600">
                Welcome to our client section, where we proudly showcase the brands
                and organizations we have had the pleasure of working with. As a
                leading software company specializing in mobile app development, web
                development, and game development, we have collaborated with a
                diverse range of clients from various industries.
            </p>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 mt-14">
                @foreach ($clients as $client)
                <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
                    <!-- <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt="" class="max-w-[90px] sm:max-w-[120px] client__img wow fadeInRight" /> -->
                    <img src="{{'storage/common/client/'. $client->logo }}" alt="" class="max-w-[90px] sm:max-w-[120px] client__img wow fadeInRight" />
                </div>
                @endforeach

                @if(count($clients)>11)
                <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
                    <a href="{{ route('allClients') }}" class="group relative w-24 py-1 overflow-hidden text-[13px] font-semibold rounded-lg bg-gradient-to-r from-[#0c386f] to-[#0f54a8] text-lg text-center shadow">
                        <div class="absolute inset-0 w-0 bg-gradient-to-r to-[#1c9ad7] from-[#0a6ea0] transition-all duration-[250ms] ease-out group-hover:w-full">
                        </div>
                        <span class="relative text-white text-base">More</span>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </section>
    {{-- Out Clients End --}}

    {{-- Out Partner --}}
    <section class="pt-10 pb-12">
        <div class="w-11/12 max-w-7xl mx-auto">
            <!--------- Title ------------>
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                    Our <span class="animated_text">Partners</span>
                    <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                </h1>
            </div>

            <p class="max-w-3xl mx-auto text-base text-center text-gray-600">
                Welcome to our client section, where we proudly showcase the brands
                and organizations we have had the pleasure of working with. As a
                leading software company specializing in mobile app development, web
                development, and game development, we have collaborated with a
                diverse range of clients from various industries.
            </p>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 mt-14">
                @foreach ($partners as $partner)
                <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
                    <!-- <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt="" class="max-w-[90px] sm:max-w-[120px] client__img wow fadeInRight" /> -->
                    <img src="{{'storage/common/partner/'. $partner->logo }}" alt="" class="max-w-[90px] sm:max-w-[120px] client__img wow fadeInRight" />
                </div>
                @endforeach

                @if(count($partners)>11)
                <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
                    <a href="{{ route('allPartners') }}" class="group relative w-24 py-1 overflow-hidden text-[13px] font-semibold rounded-lg bg-gradient-to-r from-[#0c386f] to-[#0f54a8] text-lg text-center shadow">
                        <div class="absolute inset-0 w-0 bg-gradient-to-r to-[#1c9ad7] from-[#0a6ea0] transition-all duration-[250ms] ease-out group-hover:w-full">
                        </div>
                        <span class="relative text-white text-base">More</span>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </section>
    {{-- Out Partner End --}}

    <!-- floating buttons -->
    <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">


        <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?" class="scl_link whatsapp_link" target="_blank">
            <img src="{{ asset('frontend/assets/images/whatsapp.png') }}" alt="" class="w-[45px]" />
        </a>
        <a href="tg://resolve?domain=spinnertechbd" target="_blank">
            <img src="{{ asset('frontend/assets/images/telegram.png') }}" alt="" class="w-[45px]" />
        </a>
        <a href="https://m.me/spinnertechlimited" target="_blank">
            <img src="{{ asset('frontend/assets/images/messenger.png') }}" alt="" class="w-[45px]" />
        </a>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        const baseUrl = $('meta[name="base-url"]').attr('content'); // Get base URL
        $('.load-more-btn').on('click', function() {
            const type = $(this).data('type');
            let currentPage;

            if (type === 'service') {
                currentPage = Math.ceil($('#services-container').children().length / 3) + 1;
                loadMoreData(type, currentPage, 3);
            } else if (type === 'industry') {
                currentPage = Math.ceil($('#industries-container').children().length / 5) + 1;
                loadMoreData(type, currentPage, 5);
            }
        });

        function loadMoreData(type, page, perPage) {
            $.ajax({
                // url: baseUrl + '/load-more-service', // Replace with your route
                url: `{{ route('services.load-more') }}`,
                type: 'GET',
                data: {
                    type,
                    page,
                    perPage
                },
                dataType: 'html',
                beforeSend: function() {},
                success: function(response) {
                    if (type === 'service') {
                        $('#services-container').append(response);
                    } else if (type === 'industry') {
                        $('#industries-container').append(response);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log('Server Error');
                }
            });
        }
    });
</script>
@endsection