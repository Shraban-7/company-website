
<?php

use App\Models\TeamCategory;
use App\Models\TeamDescription;
use App\Models\TeamMember;

$create_categories = TeamCategory::orderBy('id', 'ASC')->get();
$create_members = TeamMember::orderBy('id', 'ASC')->get();
$create_descriptions = TeamDescription ::orderBy('id', 'ASC')->get();

?>

@extends('frontend.layouts.app')
@section('title', 'About Us')
@section('content')

<main> <!-- =============== life at spinner tech ============= -->
  <section>
    <!-- title -->
    @foreach($create_descriptions as $create_description)
    @php
    $catwiseimage=App\Models\About\picture::where('create_team_description_id',$create_description->id)->orderBy('id','DESC')->get();
    @endphp
    <div class="text-center mb-5 mt-10">
      <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl">
        <span class="animated_text">{{ $create_description->title }}</span>
        <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
      </h1>
    </div>
    <div class="w-11/12 max-w-3xl mx-auto text-center text-[15px] mb-4">
      <p>
        {{$create_description->description}}
      </p>
    </div>

    <!--gallery  -->

    <div class="overflow-hidden text-neutral-700">
      <div class="container mx-auto px-5 py-2 lg:px-32">
        <div class="-m-1 flex flex-wrap md:-m-2">
          <div class="flex w-1/2 flex-wrap">
            @foreach($catwiseimage as $image)
            <div class=" w-1/2 h-full p-1 md:p-2">
              <img alt="gallery" class="block h-full max-h-48 w-full rounded-lg object-cover object-center wow fadeInUp" src="/storage/bulk_images/{{ $image->images }}" />
            </div>
            @endforeach
            {{-- <div class="w-1/2 p-1 md:p-2">
                <img alt="gallery"
                  class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp"
                  data-wow-delay=".2s" src="assets/images/people2.jpg" />
              </div>
              <div class="w-full p-1 md:p-2">
                <img alt="gallery"
                  class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp"
                  data-wow-delay=".3s" src="assets/images/carouselone.jpg" />
              </div> --}}
          </div>
          {{-- <div class="flex w-1/2 flex-wrap">
              <div class="w-full p-1 md:p-2">
                <img alt="gallery"
                  class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp"
                  data-wow-delay=".4s" src="assets/images/carouselone.jpg" />
              </div>
              <div class="w-1/2 p-1 md:p-2">
                <img alt="gallery"
                  class="block max-h-48 h-full w-full rounded-lg object-cover object-center wow fadeInUp"
                  data-wow-delay=".5s" src="assets/images/people4.jpg" />
              </div>
              <div class="w-1/2 p-1 md:p-2">
                <img alt="gallery"
                  class="block h-full max-h-48 w-full rounded-lg object-cover object-center wow fadeInUp"
                  data-wow-delay=".6s" src="assets/images/carouselone.jpg" />
              </div>
            </div> --}}
        </div>
      </div>
    </div>

    @endforeach
  </section>

  <!--================ our team ==============  -->
  <section>
    <!-- title -->
    <div class="text-center mb-5 mt-10">
      <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl">
        Our <span class="animated_text">Team</span>
        <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
      </h1>
    </div>
    @foreach($create_categories as $create_category)
    <h3 class="text-center mb-5 mt-10">{{ $create_category->category_name }}</h3>

    @php
    $catwisemember=App\Models\About\create_team_member::where('category_name',$create_category->category_name)->orderBy('id','DESC')->get();
    @endphp
    <!-- team member -->

    <div class="flex justify-center mb-8">
      @foreach($catwisemember as $member)
      {{-- @if($create_member->position=='Backend Developer') --}}
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown mr-8" style="padding:20px 40px;">
        <img src="/storage/team_members/{{ $member->member_image }}" alt="" class="w-[150px] h-[150px] mx-auto rounded-full wow fadeIn" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            {{$member->name}}
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            {{$member->category_name}}
          </p>
        </div>
      </div>
      {{-- <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/people4.jpg" alt="" class="w-[150px] h-[150px] mx-auto rounded-md" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Mr. Alex jr.
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Backend Developer
            </p>
          </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/people3.jpg" alt="" class="w-[150px] h-[150px] mx-auto rounded-md" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Mr. Alex jr.
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Backend Developer
            </p>
          </div>
        </div> --}}
      {{-- @endif --}}
      @endforeach
    </div>
    @endforeach
  </section>
  <!-- ================= job circular ==================== -->
  <section class="w-11/12 max-w-6xl mx-auto bg-[#ccf3d6] shadow-md place-content-center p-5 rounded-md place-items-center gap-3 mb-16">
    {{-- grid grid-cols-1 sm:grid-cols-2 --}}
    <div class="swiper banner_slider max-w-7xl w-11/12 mx-auto pt-10 pb-10">
      <div class="swiper-wrapper text-gray-700">
        <div class="swiper-slide">
          <p class="text-base font-semibold text-green-700">Career</p>
          <h3 class="text-2xl font-medium">Jsoin with us, we are hiring</h3>
          <p class="text-sm mb-4">
            Feeling stuck at your current work? We are a cool place to work with
            cool people delivering cool designs. We don’t take our employees as
            machines or make work under long hours. We work in a flexible and fun
            environment with no pressure and an excellent work-life balance.
          </p>
          <a href="job-details.html" class="group relative inline-block px-6 py-1 overflow-hidden text-[13px] font-semibold rounded-lg bg-gradient-to-r from-[#0c386f] to-[#0f54a8] text-lg shadow">
            <div class="absolute inset-0 w-0 bg-gradient-to-r to-[#1c9ad7] from-[#0a6ea0] transition-all duration-[250ms] ease-out group-hover:w-full">
            </div>
            <span class="relative text-white text-[13px]"> Apply </span>
          </a>
        </div>
        <div class="swiper-slide">
          {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="grid  items-center">
                <div class="">
                  <p class="text-xl sm:text-5xl font-bold leading-relaxed mb-3">
                    <span class="text-green-500">Turning Visions </span>
                  </p>
                  <p class="text-xl sm:text-5xl font-bold leading-relaxed mb-2">into Digital Reality</p>
                  <h2 class="text-base sm:text-lg mt-5 mb-10">
                    Bringing your ideas to life through innovative web, mobile, and game development, backed by
                    exceptional UI/UX design.
                  </h2>
                  <div class="flex md:justify-start sm:justify-between gap-3">
                    <button
                      class="bg-gradient-to-r from-cyan-500 to-green-500 px-6 py-2 text-white rounded-3xl mb-3 sm:mb-0 sm:mr-3">Learn
                      More</button>
                    <button class="bg-yellow-500 px-6 py-2 text-white rounded-3xl mb-3 sm:mb-0 sm:mr-3">Contact
                      Us</button>
                  </div>
                </div>
              </div>
              <div>
                <img class="rounded-xl object-cover w-full h-[150px] sm:h-[400px]" src="assets/images/carouselone.jpg"
                  alt="Carousel 1" />
              </div>
            </div> --}}
          <p class="text-base font-semibold text-green-700">Career</p>
          <h3 class="text-2xl font-medium">Jsoin with us, we are hiring</h3>
          <p class="text-sm mb-4">
            Feeling stuck at your current work? We are a cool place to work with
            cool people delivering cool designs. We don’t take our employees as
            machines or make work under long hours. We work in a flexible and fun
            environment with no pressure and an excellent work-life balance.
          </p>
          <a href="job-details.html" class="group relative inline-block px-6 py-1 overflow-hidden text-[13px] font-semibold rounded-lg bg-gradient-to-r from-[#0c386f] to-[#0f54a8] text-lg shadow">
            <div class="absolute inset-0 w-0 bg-gradient-to-r to-[#1c9ad7] from-[#0a6ea0] transition-all duration-[250ms] ease-out group-hover:w-full">
            </div>
            <span class="relative text-white text-[13px]"> Apply </span>
          </a>
        </div>
        <!-- ... Other swiper slides ... -->
      </div>
    </div>


    {{-- <img src="assets/images/carouselone.jpg" alt="" class="sm:ml-auto max-w-[370px] rounded-md w-full" /> --}}
  </section>








  <!-- floating buttons -->
  <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">


    <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?" class="scl_link whatsapp_link" target="_blank">
      <img src="./assets/images/whatsapp.png" alt="" class="w-[45px]" />
    </a>
    <a href="tg://resolve?domain=spinnertechbd" target="_blank">
      <img src="./assets/images/telegram.png" alt="" class="w-[45px]" />
    </a>
    <a href="https://m.me/spinnertechlimited" target="_blank">
      <img src="./assets/images/messenger.png" alt="" class="w-[45px]" />
    </a>
  </div>
</main>



@endsection