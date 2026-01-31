@extends('frontend.layouts.app')
@section('title', 'Service Details')
@section('content')

<?php
$subServices = [];
$subServiceIds = is_null($service->subServices) ? [] : json_decode($service->subServices, true);
if (!empty($subServiceIds)) { {
        $subServices = \App\Models\SubService::whereIn('id', $subServiceIds)->get();
    }
}
$budgetIds = is_null($service->budgets) ? [] : json_decode($service->budgets, true);
if (!empty($budgetIds)) { {
    $budgets = \App\Models\ServiceBudget::whereIn('id', $budgetIds)->get();
}
}

if ($setting) {
    if ($setting->company_color == 'text-green-500') {
        $gradient = 'bg-gradient-to-r from-cyan-500 to-green-500';
        $color = 'text-green-500';
        $animated_text = 'animated_text';
    } else {
        $gradient = 'bg-cyan-500';
        $color = 'text-cyan-500';
        $animated_text = 'animated_text_2';
    }
} else {
    $gradient = 'bg-gradient-to-r from-cyan-500 to-green-500';
    $color = 'text-green-500';
    $animated_text = 'animated_text';
}

?>

<main>
    <section class="bg-cover bg-no-repeat">
        <div class="px-4 mx-auto max-w-screen-xl lg:px-12">
            <h1 class="mt-7 mb-4 text-4xl font-extrabold tracking-tight leading-none text-gray-900 md:text-5xl lg:text-6xl dark:text-white">
                {{ $service->title }}
            </h1>
            {!! $service->description !!}
            <div class="flex flex-col mb-8 mt-5 lg:mb-16 space-y-4 sm:flex-row sm:justify-center sm:space-y-0 sm:space-x-4">
                <a type="button" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Request For A Quota</a>
            </div>
        </div>
    </section>

    <section>
        <div class="text-center mb-3 mt-20">
            <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                Our Software<span class="{{$animated_text}}">Development Cycle</span>
            </h1>
        </div>
        <div class="grid grid-cols-4 mt-10 mx-10 gap-5">
            @foreach ($lyfcycle as $i => $cycle)
            <div class="col-span-1">
                <div class="translate-y-3 translate-x-3 w-10 h-10 flex justify-center items-center bg-cyan-400 rounded-full">
                    {{ $i + 1 }}
                </div>
                <div class="border-2 border-blue-300 mx-2 p-3 shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] rounded-lg flex flex-col justify-center items-center bg-cyan-50" style="height:300px">
                    <p class="text-center text-2xl font-semibold">{{ $cycle->title }}</p>
                    <p>{!! $cycle->description !!}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section>
        <div class="text-center mb-3 mt-20">
            <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                <span class="{{$animated_text}}">Technology</span> We Use
                <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
            </h1>
        </div>

        <div class="max-w-7xl w-10/12 mx-auto pt-[65px] pb-[65px]">
            <div class="grid md:grid-cols-12 grid-cols-1 w-full">
                <?php
                $technologyId = 0;
                $technologies = [];
                if ($service->selectedTechnologies != null) {
                    $technologies = json_decode($service->selectedTechnologies, true);
                    if ($technologies) {
                        $firstTechnologyId = array_key_first($technologies);
                    }
                }
                ?>
                <div class="md:col-span-4">
                    @foreach ($technologies as $technologyId => $imageIds)
                    <button class="flex bg-white hover:bg-gray-100 border rounded-md w-full h-18 py-4 px-4 my-2 items-center focus:outline-none border-slate-400" onclick="openTabs('step-{{ $technologyId }}')" id="tech-btn-{{ $technologyId }}" style="{{ $technologyId == $firstTechnologyId ? 'background-color: #34D399;' : '' }}">
                        <div class="flex items-center h-full pl-4 w-full">
                            <span class="text-base font-semibold flex-1 flex justify-between">{{ App\Models\Technology::find($technologyId)->title }}
                                <i class="fa-solid fa-chevron-right"></i></span>
                        </div>
                    </button>
                    @endforeach
                </div>
                <div class="md:col-span-1"></div>
                @if(count($technologies))
                @foreach ($technologies as $technologyId => $imageIds)
                <div id="step-{{ $technologyId }}" class="md:col-span-7 step-tab {{ $technologyId != $firstTechnologyId ? 'hidden' : '' }}">
                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach ($imageIds as $imageId)
                        <div class="flex flex-col items-center p-4 bg-gradient-to-r from-cyan-300 to-slate-100 shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp">
                            @if ($imageId && ($image = App\Models\TechnologyImage::find($imageId)))
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Image" width="70px" height="70px">
                            @else
                            <img src="" alt="No Image">
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
                @endif
            </div>

        </div>
    </section>

    {{-- Sub Service --}}
    <section>
        <div class="text-center mb-3 mt-20">
            <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                <span class="{{$animated_text}}">{{ $service->title }}</span> Service
            </h1>
        </div>
        <div class="grid grid-cols-4 mt-16">
            @foreach ($subServices as $i => $service)
            <?php $i = $loop->iteration; ?>
            @if ($i % 4 < 2) <div class="col-span-1">
                <div class="w-full h-[300px]">
                    <img class="w-full h-[300px] transition duration-300 ease-in-out hover:scale-110" src="{{ storage_url($service->image_path) }}" alt="Sub Service">
                </div>
        </div>
        <div class="col-span-1">
            <div class="w-full {{ $i % 2 == 0 ? 'bg-slate-900' : 'bg-green-700' }} h-[300px] flex flex-col justify-center items-center">
                <h2 class="text-white text-center text-2xl font-semibold mb-2">
                    {{ $service->title }}
                </h2>
                <h4 class="text-white text-center">
                    {{ $service->description }}
                </h4>
            </div>
        </div>
        @else
        <div class="col-span-1">
            <div class="w-full {{ $i % 2 == 0 ? 'bg-green-700' : 'bg-slate-900' }} h-[300px] flex flex-col justify-center items-center">
                <h2 class="text-white text-center text-2xl font-semibold mb-2">
                    {{ $service->title }}
                </h2>
                <h4 class="text-white text-center">
                    {{ $service->description }}
                </h4>
            </div>
        </div>
        <div class="col-span-1">
            <div class="w-full h-[300px]">
                <img class="w-full h-[300px] transition duration-300 ease-in-out hover:scale-110" src="{{ storage_url($service->image_path) }}" alt="Sub Service">
            </div>
        </div>
        @endif
        @endforeach
        </div>
    </section>
    {{-- End Sub Service --}}

    <section class="{{$gradient}} mt-20">
        <div class="max-w-7xl w-11/12 mx-auto pt-[100px] pb-[120px]">
            <h4 class="text-center text-2xl mb-1 font-semibold">
                {{ isset($company_name) ? $company_name : 'Spinner Tech' }}
            </h4>
            <h2 class="font-bold text-4xl text-center mb-8 text-cyan-500">
                <span class="{{$animated_text}}">At a Galance</span>
            </h2>
            <div class="grid md:grid-cols-6 gap-5">
                @foreach ($journeys as $journey)
                <div class="flex flex-col items-center p-4 bg-white shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp">
                    <img src="{{ asset('storage/common/journey/'.$journey->icon) }}" class="w-10 h-10 object-cover mb-4" alt="Project" />
                    <h2 class="text-3xl font-bold mb-2 text-[#363636]">{{$journey->total_completed}}</h2>
                    <h2 class="text-base">{{$journey->title}}</h2>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-7">
        <div class="text-center mb-5 mt-10">
            <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                What our <span class="{{$animated_text}}">client says</span>
            </h1>
        </div>

        <!-- Swiper -->
        <div class="swiper mySwiper max-w-7xl w-11/12 mx-auto p-10">
            <div class="swiper-wrapper">
                @foreach ($reviews as $review)
                <div class="swiper-slide z-0 shadow-md rounded-md p-4">
                    <div class="flex items-center gap-4">
                        <img alt="client 1" src="{{ asset('storage/common/review/'.$review->icon) }}" class="h-[50px] w-[50px] rounded-full" />

                        <div>
                            <p class="mt-1 text-lg font-medium text-gray-700">
                                {{$review->name}}
                            </p>
                            <div class="flex justify-center gap-0.5 {{ $color }}">
                                @for($i=0;$i<$review->rating;$i+=1)
                                    <i class="fa-solid fa-star text-[12px]"></i>
                                    @endfor
                                    @for($i=$review->rating;$i<5;$i+=1) <i class="fa-regular fa-star text-[12px]"></i>
                                        @endfor

                            </div>
                        </div>
                    </div>

                    <p class="line-clamp-2 sm:line-clamp-none mt-4 text-gray-500">
                        {{$review->review}}
                    </p>
                </div>
                @endforeach
            </div>

            <button class="absolute top-1/2 -translate-y-1/2 right-0 client_swiper-button-next z-40">
                <i class="fa-solid fa-circle-arrow-right text-[#0c386f] text-xl"></i>
            </button>
            <button class="absolute top-1/2 -translate-y-1/2 left-0 client_swiper-button-prev z-40">
                <i class="fa-solid fa-circle-arrow-left text-[#0c386f] text-xl"></i>
            </button>
        </div>
    </section>
    <!-- ============= clients Testimonial Ends=============== -->

    {{-- Prices and packages Start --}}
    <section class="mb-10">
        <div class="text-center mb-10 mt-20">
            <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                Prices and <span class="{{$animated_text}}">Packages</span>
                {{-- <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span> --}}
            </h1>
        </div>

        @php
        $background = [
        [
        'title' => 'bg-lime-400',
        'range' => 'bg-lime-200',
        ],
        [
        'title' => 'bg-green-400',
        'range' => 'bg-green-200',
        ],
        [
        'title' => 'bg-emerald-400',
        'range' => 'bg-emerald-200',
        ],
        ];
        $counter2 = 0;

        @endphp

        <div class="grid grid-cols-3 mx-5">
            @foreach ($budgets as $budget)
            <div class="col-span-1 mb-2">
                <div class="grid grid-rows-2">
                    <div class="rounded-lg row-span-1 text-xl py-5 text-center {{ $background[$counter2 % 3]['title'] }}">
                        {{ $budget->title }}
                    </div>
                    <div class="rounded-lg row-span-1 text-xl py-5 text-center {{ $background[$counter2 % 3]['range'] }}">
                        {{ $budget->range_from }}Tk. to {{ $budget->range_to }}Tk.
                    </div>
                </div>
            </div>
            @php
            $counter2++;
            @endphp
            @endforeach
        </div>

    </section>
    {{-- Prices and Packages End --}}

    {{-- Faq Start --}}
    <section class="mb-20 mt-20">
        <div class="mx-40">
            <div class="text-center mb-5">
                <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                    Frequently Asked <span class="{{$animated_text}}">Questions</span>
                </h1>
            </div>
            <div class="bg-white w-full border border-gray-300 divide-y divide-gray-300">
                @foreach ($faqTopic as $index => $faq)
                <details>
                    <summary class="question py-3 px-4 cursor-pointer select-none w-full text-center">
                        {{ $index + 1 }}. {{ $faq->question }}
                    </summary>
                    <p class="pt-1 pb-3 px-4">{{ $faq->answer }}</p>
                </details>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Faq End --}}


    <script>
        function openTabs(tabsName) {
            var i;
            var x = document.getElementsByClassName("step-tab");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";
            }
            let activeTechnologyId = tabsName.replace('step-', '');
            var buttons = document.querySelectorAll('.flex.bg-white');
            buttons.forEach((button) => {
                button.style.backgroundColor = '';
            });
            document.getElementById('tech-btn-' + activeTechnologyId).style.backgroundColor = "#34D399";
            document.getElementById(tabsName).style.display = "block";
        }
    </script>

</main>
@endsection