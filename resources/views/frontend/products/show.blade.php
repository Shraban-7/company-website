@extends('frontend.layouts.app')
@section('title', 'Project details')
@section('content')
<main>
    <?php
    $information = $product->information;
    $modules = $product->modules;
    $features = $product->features;
    $packages = $product->packages;

    if (isset($packages)) {
    foreach ($packages as $package) {
    $dom = new \DOMDocument();

    if ($package->feature) {
    $dom->loadHTML($package->feature);
    $itemFeature = [];

    foreach ($dom->getElementsByTagName('li') as $li) {
    $itemFeature[] = $li->nodeValue;
    }
    $package->feature = $itemFeature;
    }

    if ($package->non_feature) {
    $dom->loadHTML($package->non_feature);
    $itemsNonFeature = [];
    foreach ($dom->getElementsByTagName('li') as $li) {
    $itemNonFeature[] = $li->nodeValue;
    }
    $package->non_feature = $itemNonFeature;
    }
    }
    }

    ?>

    <section class="bg-gradient-to-tr from-[#CBEDEE] to-[#F3F2F3]">
        <div class="grid grid-cols-12 gap-5 place-items-center w-11/12 max-w-6xl mx-auto py-28">
            <div class="col-span-5">
                <h2 class="text-2xl md:text-4xl mb-6 font-bold">
                    {{ $product->title }}
                </h2>
                <p class="mb-5">
                    {{ $product->description }}
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{$product->link}}" class="py-3 px-5 bg-[#15BE94] border border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] text-white rounded duration-300">Live
                        Demo</a>
                    <a href="#bottomSection" class="scroll-link py-3 px-5 border text-[#15BE94] border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] hover:text-white rounded duration-300">Buy
                        Now</a>
                </div>
            </div>

            <div class="col-span-7 wow fadeIn">
                <img src="{{ asset('storage/product/banner/' . $product->banner) }}" alt="" class="w-full" />
            </div>
        </div>
    </section>

    {{-- Benifits Start --}}
    {{-- <section class="py-24">
      <div class="max-w-6xl w-11/12 mx-auto text-center">
        <!--------- Title ------------>
        <div class="text-center mb-8">
          <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
            Benefits Of <span class="animated_text">Sales ERP Software</span>
            <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
          </h2>
          <p class="mx-auto max-w-2xl mt-8">
            There are a lot of interesting features that will boost your
            business up. We are the best ERP software company. Those features
            are going to make your work so easy and give you ultimate control
            over your business. Maintain your small or local business by using
            bdtask sales ERP.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 place-items-center gap-5">
          <div
            class="p-10 card_bg bgChangeOnHover border-t-4 border-transparent hover:border-[#0c386f] duration-500 wow fadeInUp rounded-md">
            <div class="relative">
              <img src="{{asset('frontend/images/4.webp')}}" alt="" class="mx-auto" />
    <h3 class="my-6 font-semibold text-lg">Inventory Monitoring</h3>
    <p>
        Lorem ipsum, dolor sit amet consectetur adipisicing elit.
        Quidem non voluptas numquam assumenda nulla eius perferendis
        amet ut earum totam distinctio eligendi obcaecati quasi quam
        ea et recusandae, placeat ducimus.
    </p>
    </div>
    </div>
    </div>
    </div>
    </section> --}}
    {{-- Benifits Ends --}}

    {{-- WHat is Start --}}
    <section>
        <div class="py-20">
            <div class="text-center mb-10">
                <div class="grid grid-cols-10">
                    <div class="col-span-2"></div>
                    <div class="col-span-6">
                        <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                            What is <span class="animated_text">{{ $product->title }}</span>
                            <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                        </h2>
                    </div>
                    <div class="col-span-2"></div>
                </div>
                <p class="mx-auto max-w-2xl mt-8 text-xl">
                    {{ $information->introduction ?? '' }}
                </p>
            </div>
    </section>
    {{-- What is end --}}

    {{-- Objective Start --}}
    <section class="py-24 bg-blue-50">
        <div class="max-w-6xl w-11/12 mx-auto text-center">
            <div class="text-center mb-10">
                <div class="grid grid-cols-10">
                    <div class="col-span-2"></div>
                    <div class="col-span-6">
                        <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                            Objective Of <span class="animated_text">{{ $product->title }}</span>
                            <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                        </h2>
                    </div>
                    <div class="col-span-2"></div>
                </div>

                <p class="mx-auto max-w-2xl mt-8">{{ $information->objective_desc ?? '' }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 place-items-center gap-5">
                @foreach ($product->objectives as $objective)
                <div class="p-10 w-full card_bg bgChangeOnHover border-t-4 border-transparent hover:border-[#0c386f] duration-500 wow fadeInUp rounded-md">
                    <div class="relative">
                        <img src="{{ storage_url($objective->icon) }}" alt="icon" class="mx-auto" height="70" width="70" />
                        <h3 class="my-6 font-semibold text-lg">{{ $objective->text }}</h3>
                        <p>{{ $objective->description }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Objective Ends --}}

    {{-- Features Start --}}
    <section class="py-24">
        <div class="text-center mb-10">
            <div class="grid grid-cols-10">
                <div class="col-span-2"></div>
                <div class="col-span-6">
                    <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                        {{ $product->title }} <span class="animated_text">Feature</span>
                        <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                    </h2>
                </div>
                <div class="col-span-2"></div>
            </div>

            <p class="mx-auto max-w-2xl mt-8">
                {{ $information->feature_desc ?? '' }}
            </p>
        </div>

        @if (isset($features) && count($features) > 0)
        <div class="w-11/12 max-w-6xl mx-auto flex flex-col md:flex-row justify-center items-center gap-5">
            <div class="md:w-1/2">
                <h2 class="text-xl mb-6 font-bold">
                    {{ $features[0]->title }}
                </h2>
                <p class="mb-5">
                    {{ $features[0]->description }}
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ $features[0]->link }}" class="py-3 px-5 bg-[#15BE94] border border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] text-white rounded duration-300">Live
                        Demo</a>
                    <a href="#bottomSection" class="scroll-link py-3 px-5 border text-[#15BE94] border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] hover:text-white rounded duration-300">Buy
                        Now</a>
                </div>
            </div>

            <div class="md:w-1/2">
                {{-- <img src="{{ asset('frontend/assets/images/sales-erp-software.webp') }}" alt=""
                class="w-full wow fadeInLeft" /> --}}
                <img src="{{ asset('storage/product/feature/' . $features[0]->image) }}" alt="" class="w-full wow fadeInLeft" />
            </div>
        </div>
        @endif

    </section>

    @if (isset($features) && count($features) > 1)
    @foreach ($features as $index => $feature)
    @if ($index >= 1)
    <section class="py-24 card_bg">
        <div class="w-11/12 max-w-6xl mx-auto flex flex-col-reverse md:flex-row-reverse justify-center items-center gap-8">
            <div class="md:w-1/2">
                <h2 class="text-xl mb-6 font-bold">{{ $feature->title }}:</h2>
                <p class="mb-5">
                    {{ $feature->description }}
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ $feature->link }}" class="py-3 px-5 bg-[#15BE94] border border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] text-white rounded duration-300">Live
                        Demo</a>
                    <a href="#bottomSection" class="scroll-link py-3 px-5 border text-[#15BE94] border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] hover:text-white rounded duration-300">Buy
                        Now</a>
                </div>
            </div>

            <div class="md:w-1/2">
                <img src="{{ asset('storage/product/feature/' . $feature->image) }}" alt="" class="w-full wow fadeInRight" />
            </div>
        </div>
    </section>
    @endif
    @endforeach
    @endif
    {{-- Features End --}}

    {{-- Process Start --}}
    <section>
        <div class="bg-blue-50 py-20">
            <div class="">
                <div class="text-center mb-10">
                    <div class="grid grid-cols-10">
                        <div class="col-span-2"></div>
                        <div class="col-span-6">
                            <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                                Process Of <span class="animated_text">{{ $product->title }}</span>
                                <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                            </h2>
                        </div>
                        <div class="col-span-2"></div>
                    </div>

                    <p class="mx-auto max-w-2xl mt-8">
                        {{ $information->process ?? '' }}
                    </p>
                </div>


                <!-- <div class="mt-10 flex space-x-4 w-[1100px] mx-auto">
                    <div class="w-[190px] h-[220px] bg-white rounded-md hover:scale-105 hover:transition hover:duration-500 hover:shadow-xl">
                        <div class="ms-8 mt-14">
                            <img src="/processing/recruitment.webp" alt="">
                            <p class="uppercase mt-5 font-semibold">recruitment</p>
                        </div>
                    </div>
                    <div class="w-[190px] h-[220px] bg-white rounded-md hover:scale-105 hover:transition hover:duration-500 hover:shadow-xl">
                        <div class="ms-8 mt-14">
                            <img src="/processing/allocation.webp" alt="">
                            <p class="uppercase mt-5 font-semibold">Selection & Allocation</p>
                        </div>
                    </div>
                    <div class="w-[190px] h-[220px] bg-white rounded-md hover:scale-105 hover:transition hover:duration-500 hover:shadow-xl">
                        <div class="ms-8 mt-14">
                            <img src="/processing/training.webp" alt="">
                            <p class="uppercase mt-5 font-semibold">Training & Development</p>
                        </div>
                    </div>
                    <div class="w-[190px] h-[220px] bg-white rounded-md hover:scale-105 hover:transition hover:duration-500 hover:shadow-xl">
                        <div class="ms-8 mt-14">
                            <img src="/processing/counseling.webp" alt="">
                            <p class="uppercase mt-5 font-semibold">Counselling Service</p>
                        </div>
                    </div>
                    <div class="w-[190px] h-[220px] bg-white rounded-md hover:scale-105 hover:transition hover:duration-500 hover:shadow-xl">
                        <div class="ms-8 mt-14">
                            <img src="/processing/evaluation.webp" alt="">
                            <p class="uppercase mt-5 font-semibold">Working Evaluation</p>
                        </div>
                    </div>
                    <div class="w-[190px] h-[220px] bg-white rounded-md hover:scale-105 hover:transition hover:duration-500 hover:shadow-xl">
                        <div class="ms-8 mt-14">
                            <img src="/processing/promotion.webp" alt="">
                            <p class="uppercase mt-5 font-semibold">Promotions & Demotion</p>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>
    </section>
    {{-- Process Ends --}}

    {{-- Key Feature Start --}}
    <section>
        <div class="py-20 justify-content-center">
            <div class="text-center mb-10">
                <div class="grid grid-cols-10">
                    <div class="col-span-2"></div>
                    <div class="col-span-6">
                        <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                            Key Features Of <span class="animated_text">{{ $product->title }}</span>
                            <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                        </h2>
                    </div>
                    <div class="col-span-2"></div>
                </div>
                <p class="mx-auto max-w-2xl mt-8">
                    {{ $information->key_features ?? '' }}
                </p>
            </div>

            <div class="mt-10 grid grid-cols-4 gap-4 w-[1064px] mx-auto">
                @foreach ($product->key_features as $key_feature)
                <div class="w-100 h-[300px] p-3 hover:shadow-xl bg-blue-50 hover:scale-105 hover:transition hover:duration-500">
                    <div class="mt-10 flex flex-col items-center">
                        <img src="{{ storage_url($key_feature->icon) }}" alt="icon" height="70" width="70">
                        <p class="mt-5 text-center">{{ $key_feature->text }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Key Feature Ends --}}

    {{-- Why Choose Us --}}
    <section>
        <div class="py-20 bg-blue-50">
            <div class="text-center mb-10">
                <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                    Why <span class="animated_text">Choose</span> Us
                    <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                </h2>
                <p class="mx-auto max-w-2xl mt-8">
                    {{ $information->why_choose_us ?? '' }}
                </p>
            </div>
    </section>
    {{-- Why Choose US --}}

    {{-- Modules Start --}}
    <section class="py-24">
        <!--------- Title ------------>
        <div class="text-center mb-10">
            <div class="grid grid-cols-10">
                <div class="col-span-2"></div>
                <div class="col-span-6">
                    <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                        {{ $product->title }} <span class="animated_text">Modules</span>
                        <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                    </h2>
                </div>
                <div class="col-span-2"></div>
            </div>


            <p class="mx-auto max-w-2xl mt-8">
                {{ $information->modules ?? '' }}
            </p>
        </div>
        @if (count($modules) > 0)
        <div class="w-11/12 max-w-6xl mx-auto flex flex-col md:flex-row justify-center items-center gap-5">
            <div class="md:w-1/2">
                <h2 class="text-xl mb-6 font-bold">
                    {{ $modules[0]->title }}
                </h2>
                <p class="mb-5">
                    {{ $modules[0]->description }}
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ $modules[0]->link }}" class="py-3 px-5 bg-[#15BE94] border border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] text-white rounded duration-300">Live
                        Demo</a>
                    <a href="#bottomSection" class="scroll-link py-3 px-5 border text-[#15BE94] border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] hover:text-white rounded duration-300">Buy
                        Now</a>
                </div>
            </div>

            <div class="md:w-1/2">
                {{-- <img src="{{ asset('frontend/assets/images/sales-erp-software.webp') }}" alt=""
                class="w-full wow fadeInLeft" /> --}}
                <img src="{{ asset('storage/product/module/' . $modules[0]->image) }}" alt="" class="w-full wow fadeInLeft" />
            </div>
        </div>
        @endif

    </section>

    @if (count($modules) > 1)
    @foreach ($modules as $index => $module)
    @if ($index >= 1)
    <section class="py-24 card_bg">
        <div class="w-11/12 max-w-6xl mx-auto flex flex-col-reverse md:flex-row-reverse justify-center items-center gap-8">
            <div class="md:w-1/2">
                <h2 class="text-xl mb-6 font-bold">{{ $module->title }}:</h2>
                <p class="mb-5">
                    {{ $module->description }}
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ $module->link }}" class="py-3 px-5 bg-[#15BE94] border border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] text-white rounded duration-300">Live
                        Demo</a>
                    <a href="#bottomSection" class="scroll-link py-3 px-5 border text-[#15BE94] border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] hover:text-white rounded duration-300">Buy
                        Now</a>
                </div>
            </div>

            <div class="md:w-1/2">
                <img src="{{ asset('storage/product/module/' . $module->image) }}" alt="" class="w-full wow fadeInRight" />
            </div>
        </div>
    </section>
    @endif
    @endforeach
    @endif
    {{-- Modules End --}}

    {{-- Packgae Start --}}
    <section id="bottomSection">
        <div class="w-11/12 max-w-6xl mx-auto py-24">
            <div class="text-center mb-10">
                <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                    <span class="animated_text">Pricing</span>
                    <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                </h2>
                <p class="mx-auto max-w-2xl mt-8">
                    {{ $information->packages ?? '' }}
                </p>
            </div>

            <div class="flex flex-wrap justify-center items-center gap-8">
                @foreach ($product->packages as $package)
                <div class="p-8 card_bg w-full sm:w-[45%] md:w-[35%] xl:w-[28%] wow fadeInRight bgChangeOnHover border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded">
                    <div class="relative">
                        <div class="flex flex-col items-center mb-2">
                            <h4 class="block text-2xl mb-2">{{ $package->title }}</h4>
                            <h4 class="block text-2xl font-bold mb-4 text-green-600">
                                {{ $package->price }}
                            </h4>
                            <img src="{{ storage_url($package->image) }}" alt="image" height="75px" width="50px">
                        </div>

                        <ul class="py-2">                           
                            @foreach ($package->features_list as $feature)
                            <li class="flex items-center gap-4 text-base mb-2">
                                <span><i class="fa-solid fa-check text-green-500"></i></span>
                                {{ $feature }}
                            </li>
                            @endforeach
                            
                            @foreach ($package->non_features_list as $non_feature)
                            <li class="flex items-center gap-4 text-base mb-2">
                                <span><i class="fa-solid fa-x text-red-500"></i></span>
                                {{ $non_feature }}
                            </li>
                            @endforeach
                        </ul>

                        <div class="border-t border-t-slate-300 pt-4">
                            <a href="{{ $package->link }}" class="py-3 px-10 border text-[#15BE94] border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] hover:text-white rounded duration-300 font-semibold block text-center">Buy
                                Now</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- Package Ends --}}

    {{-- Related Product Start --}}
    {{-- <section class="py-24">
            <div class="w-11/12 max-w-6xl mx-auto">
                <div class="flex justify-between items-center">
                    <h4 class="font-semibold text-lg">Related Products</h4>
                    <a href="products.html" class="text-green-500">View All</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5 mt-6">
                    <a href="product-details.html" class="p-6 rounded border shadow-md">
                        <img src="{{ asset('frontend/images/hr-manager.jpg') }}" alt="" />
    <h5 class="mt-2">Banking</h5>
    </a>
    <a href="product-details.html" class="p-6 rounded border shadow-md">
        <img src="{{ asset('frontend/images/hr-manager.jpg') }}" alt="" />
        <h5 class="mt-2">Banking</h5>
    </a>
    <a href="product-details.html" class="p-6 rounded border shadow-md">
        <img src="{{ asset('frontend/images/hr-manager.jpg') }}" alt="" />
        <h5 class="mt-2">Banking</h5>
    </a>
    <a href="product-details.html" class="p-6 rounded border shadow-md">
        <img src="{{ asset('frontend/images/hr-manager.jpg') }}" alt="" />
        <h5 class="mt-2">Banking</h5>
    </a>
    </div>
    </div>
    </section> --}}
    {{-- Related Product End --}}

    <!-- floating buttons -->
    <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">


        <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?" class="scl_link whatsapp_link" target="_blank">
            <img src="{{ asset('frontend/images/whatsapp.png') }}" alt="" class="w-[45px]" />
        </a>
        <a href="tg://resolve?domain=spinnertechbd" target="_blank">
            <img src="{{ asset('frontend/images/telegram.png') }}" alt="" class="w-[45px]" />
        </a>
        <a href="https://m.me/spinnertechlimited" target="_blank">
            <img src="{{ asset('frontend/images/messenger.png') }}" alt="" class="w-[45px]" />
        </a>
    </div>
</main>

<script>
    document.querySelectorAll('.scroll-link').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();

            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
</script>
@endsection