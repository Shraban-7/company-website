<?php

use App\Models\OurEvent;

$ourevents = OurEvent::orderBy('id', 'ASC')->get();

?>

@extends('frontend.layouts.app')
@section('title', 'About Us')
@section('content')

<main> <!-- ============================ about body ==================== -->

  <!-- hero banner -->
  <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center" style="
        background-image: url(https://images.pexels.com/photos/1416530/pexels-photo-1416530.jpeg);
      ">
    <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold" style="background: linear-gradient(181deg, #05162a, #000000a1)">
      Our Events
    </h1>
  </div>


  <section>
    @foreach($ourevents as $ourevent)
    <!-- title -->
    <div class="text-center mb-5 mt-10">
      <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl">
        Our <span class="animated_text">{{ $ourevent->title }}</span>
        <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
      </h1>
    </div>

    <!-- team member -->
    @php
    $catwiseimage=App\Models\About\OurEventsImage::where('our_event_id',$ourevent->id)->orderBy('id','DESC')->get();
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 w-11/12 max-w-6xl mx-auto mt-8 mb-12 gap-4">
      @foreach($catwiseimage as $image)
      <div class="bg-white border border-gray-200 rounded-lg shadow wow fadeInDown">
        <img src="/storage/event_images/{{ $image->images }}" alt="" class="w-full h-full mx-auto wow fadeIn" />
      </div>
      @endforeach
      {{-- <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/file.jpg" alt=""
            class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Sourav Newaz
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Manager
            </p>
          </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/people3.jpg" alt=""
            class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Sazzad-Ul Ahmed Kafi
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Marketing Manager
            </p>
          </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/people3.jpg" alt=""
            class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Sajedul Islam
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Software Enginner
            </p>
          </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/shamim.jpg" alt=""
            class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Md Ziaur Rahman Shamim
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Software Enginner
            </p>
          </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/sudipto.jpg" alt=""
            class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Sudipto Sarkar
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Software Enginner
            </p>
          </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
          <img src="assets/images/b4c90052-9df1-45a8-9ef8-b419db6608d7.jpg" alt=""
            class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

          <div class="p-5 text-center">
            <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
              Abir Hasan
            </h5>
            <p class="mb-3 font-normal text-[14px] text-gray-400">
              Software Enginner
            </p>
          </div>
        </div> --}}
    </div>
    @endforeach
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