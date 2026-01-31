<?php

?>
@extends('frontend.layouts.app')
@section('title', 'About Us')
@section('content')
  

  <main>
    <!-- ===========banner ============== -->
    <section class="sm:py-10 md:py-20">
      <div class="swiper banner_slider max-w-7xl w-11/12 mx-auto pt-10 pb-32">
        <div class="swiper-wrapper text-gray-700">
          <div class="swiper-slide">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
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
            </div>
          </div>
          <div class="swiper-slide">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="grid  items-center">
                <div class="">
                  <p class="text-xl sm:text-5xl font-bold leading-relaxed mb-3">
                    <span class="text-green-500">Where Imagination</span>
                  </p>
                  <p class="text-xl sm:text-5xl font-bold leading-relaxed mb-2">Meets Functionality</p>
                  <h2 class="text-base sm:text-lg mt-5 mb-10">
                    Merging creativity with functionality, we build seamless, user-centric applications that inspire and
                    empower.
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
                <img class="rounded-xl object-cover w-full h-[150px] sm:h-[400px]" src="assets/images/carouseltwo.jpg"
                  alt="Carousel 1" />
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <div class="grid  items-center">
                <div class="">
                  <p class="text-xl sm:text-5xl font-bold leading-relaxed mb-3">
                    <span class="text-green-500">Crafting Code, </span>
                  </p>
                  <p class="text-xl sm:text-5xl font-bold leading-relaxed mb-2">Delivering Dreams</p>
                  <h2 class="text-base sm:text-lg mt-5 mb-10">
                    From code to design, we create tailor-made software solutions that exceed expectations and deliver
                    tangible results.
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
                <img class="rounded-xl object-cover w-full h-[150px] sm:h-[400px]"
                  src="assets/images/home-office-setup.jpg" alt="Carousel 1" />
              </div>
            </div>
          </div>
          <!-- ... Other swiper slides ... -->
        </div>
      </div>
    </section>


    <!--============ motivation start===========-->
    <section class="w-11/12 mx-auto max-w-7xl pb-32">
      <div class="box-shadow-one grid grid-cols-1 md:grid-cols-4 gap-5 text-gray-700 p-7">
        <div class="flex flex-col items-center p-4 space-y-4 wow zoomIn">
          <div class="text-center">
            <img height="96px" width="96px" src="./assets/icons/01.png" alt="">
          </div>
          <div>
            <h4 class="text-xl font-bold text-center">Creative Ideas</h4>
          </div>
          <div class="text-sm max-w-md text-center leading-relaxed">
            <p>Infusing software with imaginative concepts, pushing boundaries to create unique solutions that inspire
              and captivate users.
            </p>
          </div>
        </div>
        <div class="flex flex-col items-center p-4 space-y-4 wow zoomIn">
          <div class="text-center">
            <img height="96px" width="96px" src="./assets/icons/02.png" alt="">
          </div>
          <div>
            <h4 class="text-xl font-bold text-center">Innovative Tools</h4>
          </div>
          <div class="text-sm max-w-md text-center leading-relaxed">
            <p>Employing state-of-the-art technologies to craft software that revolutionizes industries, driving
              progress and user engagement.
            </p>
          </div>
        </div>
        <div class="flex flex-col items-center p-4 space-y-4 wow zoomIn">
          <div class="text-center">
            <img height="96px" width="96px" src="./assets/icons/03.png" alt="">
          </div>
          <div>
            <h4 class="text-xl font-bold text-center">Performance Optimized</h4>
          </div>
          <div class="text-sm max-w-md text-center leading-relaxed">
            <p>Meticulously optimizing software performance to deliver lightning-fast speed, seamless interactions, and
              exceptional user experiences.
            </p>
          </div>
        </div>
        <div class="flex flex-col items-center p-4 space-y-4 wow zoomIn">
          <div class="text-center">
            <img height="96px" width="96px" src="./assets/icons/04.png" alt="">
          </div>
          <div>
            <h4 class="text-xl font-bold text-center">Goal Achievement</h4>
          </div>
          <div class="text-sm max-w-md text-center leading-relaxed">
            <p>Working together, we conquer milestones, transforming aspirations into achievements through focused
              teamwork and dedication.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!--============ motivation end===========-->

    <!--===============Services start===========-->
    <section class="w-11/12 max-w-7xl mx-auto">
      <div class="grid md:grid-cols-2 text-gray-700 gap-5 pb-24">
        <!-- left col  -->
        <div>
          <h2 class="text-2xl md:text-4xl font-semibold leading-relaxed pb-1">What <span class="animated_text">We
              Do</span></h2>
          <p class="leading-relaxed pb-4 md:pb-6">Expert Software Development Services to Fuel Your Growth</p>
          <p class="leading-relaxed pb-4 md:pb-6">
            At Spinner Tech, we take pride in our diverse range of premium services dedicated to turning your
            visions into reality. With a strong commitment to excellence, we specialize in crafting innovative mobile
            applications, intuitive web solutions, captivating game development, and exceptional UI/UX designs. Our
            holistic approach extends beyond development as we offer reliable domain and hosting solutions to ensure
            seamless online presence. We are driven by a sincere dedication to our clients, ensuring that each project
            is executed with precision, creativity, and unwavering attention to detail. At Spinner Tech, we don't
            just build products; we build relationships based on trust, quality, and results.
          </p>
          <button
            class="px-6 py-2 rounded-3xl bg-gradient-to-r from-cyan-500 to-green-500 text-white wow fadeInDownBig">Read
            More</button>
        </div>
        <!-- right  col -->
        <div class="grid md:grid-cols-2 gap-5">
          <div class="box-shadow-two rounded-md p-5 service-card wow fadeInLeft">
            <div class=" flex items-center gap-3">
              <img width="56px" height="56px" src="./assets/icons/service-1.png" alt="">
              <h5 class="text-lg font-semibold leading-relaxed">Mobile Application</h5>
            </div>
            <div class="pt-3 ">
              <p class="leading-relaxed text-sm">Our team of designers works closely with clients to create mobile app
                designs
                that are user-friendly,
                intuitive, and visually appealing. </p>
            </div>
          </div>
          <div class="box-shadow-two rounded-md p-5 service-card wow fadeInRight">
            <div class=" flex items-center gap-3">
              <img width="56px" height="56px" src="./assets/icons/service-2.png" alt="">
              <h5 class="text-lg font-semibold leading-relaxed">Web Application</h5>
            </div>
            <div class="pt-3 ">
              <p class="leading-relaxed text-sm">Our team of designers works closely with clients to create mobile app
                designs
                that are user-friendly,
                intuitive, and visually appealing. </p>
            </div>
          </div>
          <div class="box-shadow-two rounded-md p-5 service-card wow fadeInLeft">
            <div class=" flex items-center gap-3">
              <img width="56px" height="56px" src="./assets/icons/service-3.png" alt="">
              <h5 class="text-lg font-semibold leading-relaxed">UI / UX Design</h5>
            </div>
            <div class="pt-3 ">
              <p class="leading-relaxed text-sm">Our team of designers works closely with clients to create mobile app
                designs
                that are user-friendly,
                intuitive, and visually appealing. </p>
            </div>
          </div>
          <div class="box-shadow-two rounded-md p-5 service-card wow fadeInRight">
            <div class=" flex items-center gap-3">
              <img width="56px" height="56px" src="./assets/icons/service-4.png" alt="">
              <h5 class="text-lg font-semibold leading-relaxed">Domain and Hosting</h5>
            </div>
            <div class="pt-3 ">
              <p class="leading-relaxed text-sm">Our team of designers works closely with clients to create mobile app
                designs
                that are user-friendly,
                intuitive, and visually appealing. </p>
            </div>
          </div>
          <div class="box-shadow-two rounded-md p-5 service-card wow fadeInLeft">
            <div class=" flex items-center gap-3">
              <img width="56px" height="56px" src="./assets/icons/service-5.png" alt="">
              <h5 class="text-lg font-semibold leading-relaxed">Game Development</h5>
            </div>
            <div class="pt-3 ">
              <p class="leading-relaxed text-sm">Our team of designers works closely with clients to create mobile app
                designs
                that are user-friendly,
                intuitive, and visually appealing. </p>
            </div>
          </div>

        </div>

      </div>
    </section>
    <!--===============Services end===========-->


    <!-- ==================== Technologies we use =============== -->
    <section class="w-11/12 max-w-7xl mx-auto">
      <div class="max-w-screen-xl px-4  sm:py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-y-8 lg:items-center lg:gap-x-16">
          <div class="mx-auto max-w-3xl text-center">
            <!--------- Title ------------>
            <div class="text-center mb-5 ">
              <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                <span class="animated_text">Technologies</span>
                <span class="">We Use</span>
                <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
              </h1>
            </div>

            <p class="mt-4 text-base text-gray-600">
              Our digital solutions deliver a real impact and serve as a
              foundation for future growth. We simplify the complexity of the
              digital world to achieve more significant results.
            </p>
          </div>

          <div class="grid grid-cols-2 gap-5 sm:grid-cols-3">
            <div class="block rounded-xl border border-gray-100 p-5 shadow-sm wow fadeInLeft tech-card">
              <div class="flex items-center gap-4 justify-center">
                <img height="96" width="96" src="./assets/icons/laravel.png" alt="">
              </div>
              <p class="hidden sm:mt-1 md:mt-5 sm:block sm:text-sm sm:text-gray-600 leading-relaxed">
                Navigating the Digital Realm with Laravel: Unleashing Robust Web Solutions for Unparalleled User
                Experiences.
              </p>
            </div>

            <div class="block rounded-xl border border-gray-100 p-5 shadow-sm wow fadeInDown tech-card">

              <div class="flex items-center gap-4 justify-center">
                <img height="96" width="96" src="./assets/icons/node.png" alt="">
              </div>

              <p class="hidden sm:mt-1 md:mt-5 sm:block sm:text-sm sm:text-gray-600">
                Catalyzing Growth and Efficiency: Harnessing Node.js for Dynamic Backend Solutions and Real-time
                Applications.
              </p>
            </div>

            <div class="block rounded-xl border border-gray-100 p-5 shadow-sm  wow fadeInRight tech-card">

              <div class="flex items-center gap-4 justify-center">
                <img height="96" width="96" src="./assets/icons/react.png" alt="">

              </div>

              <p class="hidden sm:mt-1 md:mt-5 sm:block sm:text-sm sm:text-gray-600">
                Architecting the Future of Web Interaction: Fueling Creativity and Engagement through Reactive User
                Interfaces.
              </p>
            </div>

            <div class="block rounded-xl border border-gray-100 p-5 shadow-sm wow fadeInLeft tech-card">
              <div class="flex items-center gap-4 justify-center">
                <img height="96" width="96" src="./assets/icons/flutter.png" alt="">

              </div>

              <p class="hidden sm:mt-1 md:mt-5 sm:block sm:text-sm sm:text-gray-600">
                Fusing Artistry and Technology: Transforming Ideas into Vibrant Cross-Platform Experiences using
                Flutter's Unified Framework.
              </p>
            </div>

            <div class="block rounded-xl border border-gray-100 p-4 shadow-sm wow fadeInUp tech-card">
              <div class="flex items-center gap-4 justify-center">
                <img height="96" width="96" src="./assets/icons/kotlin.png" alt="">

              </div>

              <p class="hidden sm:mt-1 md:mt-5 sm:block sm:text-sm sm:text-gray-600">
                Empowering the Mobile Landscape: Crafting High-Performance, Feature-Rich Apps with Kotlin's Modern and
                Expressive Syntax.
              </p>
            </div>

            <div class="block rounded-xl border border-gray-100 p-5 shadow-sm wow fadeInRight tech-card">
              <div class="flex items-center gap-4 justify-center">
                <img height="96" width="96" src="./assets/icons/unity.png" alt="">

              </div>

              <p class="hidden sm:mt-1 md:mt-5 sm:block sm:text-sm sm:text-gray-600">
                Unleashing Imagination through Unity: Pioneering Immersive Realities and Interactive Worlds that
                Transcend Boundaries.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===========status ============== -->
    <section class="bg-gradient-to-r from-cyan-500 to-green-500">
      <div class="max-w-7xl w-11/12 mx-auto pt-[100px] pb-[120px]">
        <h4 class="text-center text-2xl mb-1 font-semibold">Spinner Tech</h4>
        <h2 class="font-bold text-4xl text-center mb-8 text-cyan-500">
          <span class="animated_text">At a Galance</span>
        </h2>
        <div class="grid md:grid-cols-6 gap-5">
          <div
            class="flex flex-col items-center p-4 bg-white shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp">
            <img src="assets/images/cubes.png" class="w-10 h-10 object-cover mb-4" alt="Project" />
            <h2 class="text-3xl font-bold mb-2 text-[#363636]">100+</h2>
            <h2 class="text-base">Projects</h2>
          </div>
          <div
            class="flex flex-col items-center p-4 bg-white shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp"
            data-wow-delay=".4s">
            <img src="assets/images/clipboard.png" class="w-10 h-10 object-cover mb-4" alt="Project" />
            <h2 class="text-3xl font-bold mb-2 text-[#363636]">50+</h2>
            <h2 class="text-base">Products</h2>
          </div>
          <div
            class="flex flex-col items-center p-4 bg-white shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp"
            data-wow-delay=".5s">
            <img src="assets/images/leader.png" class="w-10 h-10 object-cover mb-4" alt="Project" />
            <h2 class="text-3xl font-bold mb-2 text-[#363636]">50+</h2>
            <h2 class="text-base">Experts</h2>
          </div>
          <div
            class="flex flex-col items-center p-4 bg-white shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp"
            data-wow-delay=".7s" data-aos="fade-left">
            <img src="assets/images/coronavirus.png" class="w-10 h-10 object-cover mb-4" alt="Project" />
            <h2 class="text-3xl font-bold mb-2 text-[#363636]">50+</h2>
            <h2 class="text-base">Countries</h2>
          </div>
          <div
            class="flex flex-col items-center p-4 bg-white shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp"
            data-wow-delay=".8s" data-aos="fade-left">
            <img src="assets/images/client.png" class="w-10 h-10 object-cover mb-4" alt="Project" />
            <h2 class="text-3xl font-bold mb-2 text-[#363636]">1000+</h2>
            <h2 class="text-base">Happy Clients</h2>
          </div>
          <div
            class="flex flex-col items-center p-4 bg-white shadow-md rounded-md hover:translate-y-[-10px] duration-300 wow fadeInUp"
            data-wow-delay=".9s" data-aos="fade-left">
            <img src="assets/images/experience.png" class="w-10 h-10 object-cover mb-4" alt="Project" />
            <h2 class="text-3xl font-bold mb-2 text-[#363636]">5+</h2>
            <h2 class="text-base text-center">Years of Experienced</h2>
          </div>
        </div>
      </div>
    </section>

    <!-- =========== products ================ -->
    <section class="py-9 w-11/12 max-w-7xl mx-auto">
      <div class="my-4">
        <!--------- Title ------------>
        <div class="text-center mb-5 mt-10">
          <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
            Our <span class="animated_text">Projects</span>
            <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
          </h1>
        </div>
        <p class="text-center mt-3 max-w-3xl mx-auto text-gray-600 mb-12">
          Our software company offers a wide range of products designed to
          meet the needs of businesses across various industries. Our products
          are built with cutting-edge technology and are constantly updated to
          ensure they are always up-to-date with the latest trends and
          standards.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 place-items-center items-center">
        <a href="#" class="group relative block bg-black wow fadeInDown">
          <img alt="Developer" src="assets/images/preview.png"
            class="absolute inset-0 h-full w-full object-cover opacity-75 transition-opacity group-hover:opacity-50" />

          <div class="relative p-4 sm:p-6 lg:p-8">
            <p class="text-sm font-bold uppercase tracking-widest">
              Fully responsive
            </p>

            <p class="text-xl font-bold text-white sm:text-2xl">E-commerce</p>

            <div class="mt-32 sm:mt-48 lg:mt-64">
              <div
                class="translate-y-8 transform opacity-0 transition-all group-hover:translate-y-0 group-hover:opacity-100">
                <p class="text-sm text-white">
                  Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                  Omnis perferendis hic asperiores quibusdam quidem voluptates
                  doloremque reiciendis nostrum harum. Repudiandae?
                </p>
              </div>
            </div>
          </div>
        </a>
        <a href="#" class="group relative block bg-black wow fadeInDown">
          <img alt="project 2" src="assets/images/medheal.png"
            class="absolute inset-0 h-full w-full object-cover opacity-75 transition-opacity group-hover:opacity-50" />

          <div class="relative p-4 sm:p-6 lg:p-8">
            <p class="text-sm font-bold uppercase tracking-widest">
              Fully responsive
            </p>

            <p class="text-xl font-bold text-white sm:text-2xl">E-commerce</p>

            <div class="mt-32 sm:mt-48 lg:mt-64">
              <div
                class="translate-y-8 transform opacity-0 transition-all group-hover:translate-y-0 group-hover:opacity-100">
                <p class="text-sm text-white">
                  Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                  Omnis perferendis hic asperiores quibusdam quidem voluptates
                  doloremque reiciendis nostrum harum. Repudiandae?
                </p>
              </div>
            </div>
          </div>
        </a>
        <a href="#" class="group relative block bg-black wow fadeInDown">
          <img alt="project 3 " src="assets/images/website2.jpg"
            class="absolute inset-0 h-full w-full object-cover opacity-75 transition-opacity group-hover:opacity-50" />

          <div class="relative p-4 sm:p-6 lg:p-8">
            <p class="text-sm font-bold uppercase tracking-widest">
              Fully responsive
            </p>

            <p class="text-xl font-bold text-white sm:text-2xl">E-commerce</p>

            <div class="mt-32 sm:mt-48 lg:mt-64">
              <div
                class="translate-y-8 transform opacity-0 transition-all group-hover:translate-y-0 group-hover:opacity-100">
                <p class="text-sm text-white">
                  Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                  Omnis perferendis hic asperiores quibusdam quidem voluptates
                  doloremque reiciendis nostrum harum. Repudiandae?
                </p>
              </div>
            </div>
          </div>
        </a>
        <a href="#" class="group relative block bg-black wow fadeInDown">
          <img alt="project 4" src="assets/images/medheal.png"
            class="absolute inset-0 h-full w-full object-cover opacity-75 transition-opacity group-hover:opacity-50" />

          <div class="relative p-4 sm:p-6 lg:p-8">
            <p class="text-sm font-bold uppercase tracking-widest">
              Fully responsive
            </p>

            <p class="text-xl font-bold text-white sm:text-2xl">E-commerce</p>

            <div class="mt-32 sm:mt-48 lg:mt-64">
              <div
                class="translate-y-8 transform opacity-0 transition-all group-hover:translate-y-0 group-hover:opacity-100">
                <p class="text-sm text-white">
                  Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                  Omnis perferendis hic asperiores quibusdam quidem voluptates
                  doloremque reiciendis nostrum harum. Repudiandae?
                </p>
              </div>
            </div>
          </div>
        </a>
        <a href="#" class="group relative block bg-black wow fadeInDown">
          <img alt="project 5" src="assets/images/preview.png"
            class="absolute inset-0 h-full w-full object-cover opacity-75 transition-opacity group-hover:opacity-50" />

          <div class="relative p-4 sm:p-6 lg:p-8">
            <p class="text-sm font-bold uppercase tracking-widest">
              Fully responsive
            </p>

            <p class="text-xl font-bold text-white sm:text-2xl">E-commerce</p>

            <div class="mt-32 sm:mt-48 lg:mt-64">
              <div
                class="translate-y-8 transform opacity-0 transition-all group-hover:translate-y-0 group-hover:opacity-100">
                <p class="text-sm text-white">
                  Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                  Omnis perferendis hic asperiores quibusdam quidem voluptates
                  doloremque reiciendis nostrum harum. Repudiandae?
                </p>
              </div>
            </div>
          </div>
        </a>
        <a href="#" class="group relative block bg-black wow fadeInDown">
          <img alt="project 6" src="assets/images/website2.jpg"
            class="absolute inset-0 h-full w-full object-cover opacity-75 transition-opacity group-hover:opacity-50" />

          <div class="relative p-4 sm:p-6 lg:p-8">
            <p class="text-sm font-bold uppercase tracking-widest">
              Fully responsive
            </p>

            <p class="text-xl font-bold text-white sm:text-2xl">E-commerce</p>

            <div class="mt-32 sm:mt-48 lg:mt-64">
              <div
                class="translate-y-8 transform opacity-0 transition-all group-hover:translate-y-0 group-hover:opacity-100">
                <p class="text-sm text-white">
                  Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                  Omnis perferendis hic asperiores quibusdam quidem voluptates
                  doloremque reiciendis nostrum harum. Repudiandae?
                </p>
              </div>
            </div>
          </div>
        </a>
      </div>

      <div class="flex justify-center">
        <a href="products.html"
          class="group relative w-32 py-1 overflow-hidden text-[13px] font-semibold rounded-3xl bg-gradient-to-r from-cyan-500 to-green-500 text-lg text-center shadow mt-6">
          <div
            class="absolute inset-0 w-0 bg-gradient-to-r to-green-500 from-cyan-600 transition-all duration-[250ms] ease-out group-hover:w-full">
          </div>
          <span class="relative text-white text-base">More</span>
        </a>
      </div>
    </section>

    <!-- ======================= clients Logos ======================= -->
    <section class="pt-10">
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
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] sm:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg" alt=""
              class="max-w-[90px] md:max-w-[100px] lg:max-w-[120px] client__img wow fadeInRight" />
          </div>
          <div class="h-28 sm:h-40 w-full flex justify-center items-center clientImg__wrapper text-gray-500">
            <a href="all-clients.html"
              class="group relative w-24 py-1 overflow-hidden text-[13px] font-semibold rounded-3xl bg-gradient-to-r from-cyan-500 to-green-500 text-lg text-center shadow">
              <div
                class="absolute inset-0 w-0 bg-gradient-to-r to-cyan-600 from-green-500 transition-all duration-[250ms] ease-out group-hover:w-full">
              </div>
              <span class="relative text-white text-base">More</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ============= clients Testimonial=============== -->
    <section class="py-7">
      <!--------- Title ------------>
      <div class="text-center mb-5 mt-10">
        <h1 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
          What our <span class="animated_text">client says</span>
          <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
        </h1>
      </div>

      <!-- Swiper -->
      <div class="swiper mySwiper max-w-7xl w-11/12 mx-auto p-10">
        <div class="swiper-wrapper">
          <div class="swiper-slide z-0">
            <div class="flex items-center gap-4">
              <img alt="client 1" src="assets/images/people1.jpg" class="h-[50px] w-[50px] rounded-full" />

              <div>
                <p class="mt-1 text-lg font-medium text-gray-700">
                  Paul Starr
                </p>
                <div class="flex justify-center gap-0.5 text-green-500">
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                </div>
              </div>
            </div>

            <p class="line-clamp-2 sm:line-clamp-none mt-4 text-gray-500">
              The software developed by Spinner Tech has transformed our
              business. It is easy to use and has improved our efficiency
              tenfold. The team was highly responsive to our needs and
              delivered the project on time and within budget.
            </p>
          </div>
          <div class="swiper-slide z-0">
            <div class="flex items-center gap-4">
              <img alt="client 1" src="assets/images/people1.jpg" class="h-[50px] w-[50px] rounded-full" />

              <div>
                <p class="mt-1 text-lg font-medium text-gray-700">
                  Paul Starr
                </p>
                <div class="flex justify-center gap-0.5 text-green-500">
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                </div>
              </div>
            </div>

            <p class="line-clamp-2 sm:line-clamp-none mt-4 text-gray-500">
              The software developed by Spinner Tech has transformed our
              business. It is easy to use and has improved our efficiency
              tenfold. The team was highly responsive to our needs and
              delivered the project on time and within budget.
            </p>
          </div>
          <div class="swiper-slide z-0">
            <div class="flex items-center gap-4">
              <img alt="client 1" src="assets/images/people1.jpg" class="h-[50px] w-[50px] rounded-full" />

              <div>
                <p class="mt-1 text-lg font-medium text-gray-700">
                  Paul Starr
                </p>
                <div class="flex justify-center gap-0.5 text-green-500">
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                </div>
              </div>
            </div>

            <p class="line-clamp-2 sm:line-clamp-none mt-4 text-gray-500">
              The software developed by Spinner Tech has transformed our
              business. It is easy to use and has improved our efficiency
              tenfold. The team was highly responsive to our needs and
              delivered the project on time and within budget.
            </p>
          </div>
          <div class="swiper-slide z-0">
            <div class="flex items-center gap-4">
              <img alt="client 1" src="assets/images/people1.jpg" class="h-[50px] w-[50px] rounded-full" />

              <div>
                <p class="mt-1 text-lg font-medium text-gray-700">
                  Paul Starr
                </p>
                <div class="flex justify-center gap-0.5 text-green-500">
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                </div>
              </div>
            </div>

            <p class="line-clamp-2 sm:line-clamp-none mt-4 text-gray-500">
              The software developed by Spinner Tech has transformed our
              business. It is easy to use and has improved our efficiency
              tenfold. The team was highly responsive to our needs and
              delivered the project on time and within budget.
            </p>
          </div>
          <div class="swiper-slide z-0">
            <div class="flex items-center gap-4">
              <img alt="client 1" src="assets/images/people1.jpg" class="h-[50px] w-[50px] rounded-full" />

              <div>
                <p class="mt-1 text-lg font-medium text-gray-700">
                  Paul Starr
                </p>
                <div class="flex justify-center gap-0.5 text-green-500">
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                  <i class="fa-solid fa-star text-[12px]"></i>
                </div>
              </div>
            </div>

            <p class="line-clamp-2 sm:line-clamp-none mt-4 text-gray-500">
              The software developed by Spinner Tech has transformed our
              business. It is easy to use and has improved our efficiency
              tenfold. The team was highly responsive to our needs and
              delivered the project on time and within budget.
            </p>
          </div>
        </div>

        <button class="absolute top-1/2 -translate-y-1/2 right-0 client_swiper-button-next z-40">
          <i class="fa-solid fa-circle-arrow-right text-[#0c386f] text-xl"></i>
        </button>
        <button class="absolute top-1/2 -translate-y-1/2 left-0 client_swiper-button-prev z-40">
          <i class="fa-solid fa-circle-arrow-left text-[#0c386f] text-xl"></i>
        </button>
      </div>
    </section>

    <!-- floating buttons -->
    <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">


      <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?"
        class="scl_link whatsapp_link" target="_blank">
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