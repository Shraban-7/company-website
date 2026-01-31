@extends('frontend.layouts.app')
@section('title', 'Venture Tech Parner')
@section('content')

  <section class="bg-gradient-to-tr from-[#CBEDEE] to-[#F3F2F3]">
   <div class="grid grid-cols-12 gap-5 place-items-center w-11/12 max-w-6xl mx-auto py-28">
     <div class="col-span-5">
       <span class="text-gray-400 mb-4 tracking-wide">Venture Tech Partner</span>
       <h2 class="text-2xl md:text-4xl mb-6 font-bold">
        Empowering Your Growth & Innovation Journey
       </h2>
       <div class="flex items-center">
        <div style="width: 64px;height: 3px;background-color: #f1592a;margin-right:5px;"></div>
        <h2 class="font-bold">
          Venture Tech Partnership With Us
         </h2>
       </div>
       
       <p class="my-5">
        Our collaborative approach empowers your business to reach new heights through cutting-edge technology, strategic guidance, and a shared commitment to progress.
       </p>
       <div class="flex items-center gap-3">
         <a href="#"
           class="py-3 px-5 bg-[#15BE94] border border-[#15BE94] hover:bg-[#118568] hover:border-[#118568] text-white rounded-3xl duration-300">
           Get Free Advice</a>
       </div>
     </div>

     <div class="col-span-7 wow fadeIn">
       <img src="{{asset('ui/frontend/assets/images/sales-erp-software.webp')}}" alt="" class="w-full" />
     </div>
   </div>
 </section>

 <section class="py-24">
   <div class="max-w-6xl w-11/12 mx-auto text-center">
     <!--------- Title ------------>
     <span class="text-gray-400 mb-4 tracking-wide">What we do</span>
     <div class="text-center mb-8">
       
       <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
         <span class="animated_text">Discover Our Tailored Offerings For You</span>
         <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
       </h2>
       <p class="mx-auto max-w-2xl mt-8">
        Are you excited to steer your company's growth and propel it ahead? At Innotech, we've got you covered for all your product development and technological requirements. Our holistic approach, where advanced technology meets human expertise, empowers you to craft extraordinary product experiences.
       </p>
     </div>

     <div class="grid grid-cols-3 sm:grid-cols-2 xl:grid-cols-3 place-items-center gap-3">

  
       <div
         class="py-6 px-6 card_bg bgChangeOnHover border-t-4 border-transparent hover:border-[#0c386f] duration-500 wow fadeInUp rounded-md">
         <div class="hww_new_whatwedo_box_top relative">
          <p style="font-weight: bold;">.01</p>
          <img src="{{asset('ui/frontend/assets/images/cube-1.webp')}}" alt="hww_whatwedo_img1">
          </div>
          <div class="hww_new_whatwedo_box_bottom relative">
          <p>Technology &amp; Project Management </p>
          </div>
       </div>
       <div
         class="py-9 px-6 card_bg bgChangeOnHover wow fadeInUp border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded-md">
         <div class="hww_new_whatwedo_box_top relative">
          <p style="font-weight: bold;">.02</p>
          <img src="{{asset('ui/frontend/assets/images/intersection-1.webp')}}" alt="hww_whatwedo_img1">
          </div>
          <div class="hww_new_whatwedo_box_bottom relative">
          <p>Data analysis &amp; Data Ware Housing</p>
          </div>
       </div>
       <div
         class="py-10 px-6 card_bg bgChangeOnHover wow fadeInUp border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded-md">
         <div class="hww_new_whatwedo_box_top relative">
          <p style="font-weight: bold;">.03</p>
          <img src="{{asset('ui/frontend/assets/images/sphere-1.webp')}}" alt="hww_whatwedo_img1">
          </div>
          <div class="hww_new_whatwedo_box_bottom relative">
          <p>Technology Collaboration </p>
          </div>
       </div>
       <div
         class="py-6 px-6 card_bg bgChangeOnHover wow fadeInUp border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded-md">
         <div class="hww_new_whatwedo_box_top relative">
          <p style="font-weight: bold;">.04</p>
          <img src="{{asset('ui/frontend/assets/images/pie-chart-1.webp')}}" alt="hww_whatwedo_img1">
          </div>
          <div class="hww_new_whatwedo_box_bottom relative">
          <p>Software Development &amp; Design UX/UI </p>
          </div>
       </div>
       <div
         class="py-6 px-6 card_bg bgChangeOnHover wow fadeInUp border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded-md">
         <div class="hww_new_whatwedo_box_top relative">
          <p style="font-weight: bold;">.05</p>
          <img src="{{asset('ui/frontend/assets/images/pyramid-1.webp')}}" alt="hww_whatwedo_img1">
          </div>
          <div class="hww_new_whatwedo_box_bottom relative">
          <p>Training &amp; Guidance </p>
          </div>
       </div>
       <div
         class="py-6 px-6 card_bg bgChangeOnHover wow fadeInUp border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded-md">
         <div class="hww_new_whatwedo_box_top relative">
          <p style="font-weight: bold;">.01</p>
          <img src="{{asset('ui/frontend/assets/images/flat-1.webp')}}" alt="hww_whatwedo_img1">
          </div>
          <div class="hww_new_whatwedo_box_bottom relative">
          <p>Improvement  &amp; Maintanance </p>
          </div>
       </div>
     </div>
   </div>
 </section>

 <section class="py-24">
   <div class="max-w-6xl w-11/12 mx-auto text-center">
     <!--------- Title ------------>
     <span class="text-gray-400 mb-4 tracking-wide">Our Benefits</span>
     <div class="text-center mb-8">
       
       <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
         <span class="animated_text">Key Benefits For Our Partner</span>
         <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
       </h2>
       <p class="mx-auto max-w-2xl mt-8">
        Are you excited to steer your company's growth and propel it ahead? At Innotech, we've got you covered for all your product development and technological requirements. Our holistic approach, where advanced technology meets human expertise, empowers you to craft extraordinary product experiences.
       </p>
     </div>

     <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 place-items-center gap-3">
       <div
         class="py-16 px-6 card_bg bgChangeOnHover border-t-4 border-transparent hover:border-[#0c386f] duration-500 wow fadeInUp rounded-md">
         <div class="relative">
           <img src="{{asset('ui/frontend/assets/images/Frame-1707479316.webp')}}" alt="" class="mx-auto" />
           <h3 class="my-6 font-semibold text-lg">Business benefit</h3>
           <p>
            At InnoTech, we have embraced a multitude of industries, leveraging available resources to expedite project development. From finance and healthcare to e-commerce, insurance, and warehouse, we harness our versatile knowledge to craft customized solutions that drive progress.
           </p>
         </div>
       </div>
       <div
         class="py-20 px-6 card_bg bgChangeOnHover wow fadeInUp border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded-md">
         <div class="relative">
           <img src="{{asset('ui/frontend/assets/images/Frame-1707479317.webp')}}" alt="" class="mx-auto" />
           <h3 class="my-6 font-semibold text-lg">Cost & Value</h3>
           <p>
            Our journey is marked by diverse projects, through the abillity to adapt to innovative requirements, customize with deep expertise and experience, Innotech understand which advance solutions best support cost-effective measures.
           </p>
         </div>
       </div>
       <div
         class="py-10 px-6 card_bg bgChangeOnHover wow fadeInUp border-t-4 border-transparent hover:border-[#0c386f] duration-500 rounded-md">
         <div class="relative">
           <img src="{{asset('ui/frontend/assets/images/Frame-1707479317-2.webp')}}" alt="" class="mx-auto" />
           <h3 class="my-6 font-semibold text-lg">Technical benefit</h3>
           <p>
            Our confidence springs from the wealth of experience we've acquired working on a variety of projects. This experience helps us understand the ins and outs of different business activities. At Innotech, we have a deep understanding of how to efficiently roll out new solutions, tackle industry challenges, and smartly seize opportunities
           </p>
         </div>
       </div>
     </div>
   </div>
 </section>
 <div class="mt-16 mb-10 text-center w-11/12 max-w-6xl mx-auto">
   <p class="text-gray-600 text-sm">--Advertisement--</p>
   <img src="{{asset('ui/frontend/assets/images/advertise.png')}}" alt="" class="w-[90%] mx-auto" />
 </div>



 <section class="py-24">
   <div class="w-11/12 max-w-6xl mx-auto mt-16">
     <!--------- Title ------------>
     <div class="text-center">
       <span class="text-gray-400 mb-4 tracking-wide text-center">Client’s Story</span>
     </div>
     
     <div class="text-center mb-8">
       
       <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
         <span class="animated_text">The Success Story Of My Clients</span>
         <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
       </h2>
     </div>
     <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
       <div class="wow fadeInUp border">
         <img src="{{asset('ui/frontend/assets/images/fuel_management_system_for_fleet.jpg')}}" alt="" />
         <a href="#" class="font-semibold my-2 block px-5">Top 12 Benifits</a>
         <p class="text-gray-400 italic text-sm mb-2 p-5">
           Monday, 13 Apr, 2022
         </p>
         <p class="px-5">
           Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illo
           odit enim asperiores? Nulla dolores assumenda aut suscipit,
           facilis tempore totam ex minus, veritatis est, architecto modi.
           Dolores cum totam vel?
         </p>
       </div>
       <div class="wow fadeInUp border">
           <img src="{{asset('ui/frontend/assets/images/fuel_management_system_for_fleet.jpg')}}" alt="" />
           <a href="#" class="font-semibold my-2 block px-5">Top 12 Benifits</a>
           <p class="text-gray-400 italic text-sm mb-2 p-5">
             Monday, 13 Apr, 2022
           </p>
           <p class="px-5">
             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illo
             odit enim asperiores? Nulla dolores assumenda aut suscipit,
             facilis tempore totam ex minus, veritatis est, architecto modi.
             Dolores cum totam vel?
           </p>
         </div>
         <div class="wow fadeInUp border">
           <img src="{{asset('ui/frontend/assets/images/fuel_management_system_for_fleet.jpg')}}" alt="" />
           <a href="#" class="font-semibold my-2 block px-5">Top 12 Benifits</a>
           <p class="text-gray-400 italic text-sm mb-2 p-5">
             Monday, 13 Apr, 2022
           </p>
           <p class="px-5">
             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illo
             odit enim asperiores? Nulla dolores assumenda aut suscipit,
             facilis tempore totam ex minus, veritatis est, architecto modi.
             Dolores cum totam vel?
           </p>
         </div>
         <div class="wow fadeInUp border">
           <img src="{{asset('ui/frontend/assets/images/fuel_management_system_for_fleet.jpg')}}" alt="" />
           <a href="#" class="font-semibold my-2 block px-5">Top 12 Benifits</a>
           <p class="text-gray-400 italic text-sm mb-2 p-5">
             Monday, 13 Apr, 2022
           </p>
           <p class="px-5">
             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illo
             odit enim asperiores? Nulla dolores assumenda aut suscipit,
             facilis tempore totam ex minus, veritatis est, architecto modi.
             Dolores cum totam vel?
           </p>
         </div>
     </div>

     
   </div>
 </section>

 <section class="py-24">
   <div class="w-11/12 max-w-6xl mx-auto mt-16">
     <!--------- Title ------------>
     <div class="text-center">
       <span class="text-gray-400 mb-4 tracking-wide text-center">Our Offering</span>
     </div>
     
     <div class="text-center mb-8">
       
       <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
         <span class="animated_text">Explore our offerings beyond your technical needs</span>
         <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
       </h2>
     </div>
     <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-8">
       <div class="wow fadeInUp border">
         <img src="{{asset('ui/frontend/assets/images/fuel_management_system_for_fleet.jpg')}}" alt="" />
         <a href="#" class="font-semibold my-2 block px-5">Top 12 Benifits</a>
         <p class="px-5">
           Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illo
           odit enim asperiores? Nulla dolores assumenda aut suscipit,
           facilis tempore totam ex minus, veritatis est, architecto modi.
           Dolores cum totam vel?
         </p>
       </div>
       <div class="wow fadeInUp border">
           <img src="{{asset('ui/frontend/assets/images/fuel_management_system_for_fleet.jpg')}}" alt="" />
           <a href="#" class="font-semibold my-2 block px-5">Top 12 Benifits</a>
           <p class="px-5">
             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illo
             odit enim asperiores? Nulla dolores assumenda aut suscipit,
             facilis tempore totam ex minus, veritatis est, architecto modi.
             Dolores cum totam vel?
           </p>
         </div>
         <div class="wow fadeInUp border">
           <img src="{{asset('ui/frontend/assets/images/fuel_management_system_for_fleet.jpg')}}" alt="" />
           <a href="#" class="font-semibold my-2 block px-5">Top 12 Benifits</a>
           <p class="px-5">
             Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illo
             odit enim asperiores? Nulla dolores assumenda aut suscipit,
             facilis tempore totam ex minus, veritatis est, architecto modi.
             Dolores cum totam vel?
           </p>
         </div>

     </div>

     
   </div>
 </section>
 <!-- ============= clients Testimonial=============== -->
 <section class="py-7">
   <!--------- Title ------------>
   <div class="text-center">
       <span class="text-gray-400 tracking-wide text-center">Testimonials</span>
     </div>
   <div class="text-center mb-5 mt-10">
     <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
       What our <span class="animated_text">client says</span>
       <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
     </h2>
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

 <section class="py-24">
   <div class="max-w-6xl w-11/12 mx-auto">
     <!--------- Title ------------>
     <div class="max-w-6xl w-11/12 mx-auto text-center">
       <span class="text-gray-400 mb-4 tracking-wide">Contact Us</span>
     </div>
     
     <div class="text-center mb-8">
       
       <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
         <span class="animated_text">Turn your idea to life</span>
         <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
       </h2>
     </div>

     <div class="max-w-6xl w-11/12 mx-auto my-10 grid grid-cols-1 md:grid-cols-2 items-center gap-10">

       <div class="h-[250px] sm:h-[300] md:h-full max-w-[420px] mx-auto md:ml-auto md:mx-0">
         <img src="{{asset('ui/frontend/assets/images/sales-erp-software.webp')}}" alt="" class="w-full" />
       </div>

       <div class="h-full w-full max-w-[420px] rounded-lg mx-auto md:mr-auto md:mx-0 flex items-center wow fadeInDown"
       style="
         box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px,
           rgba(0, 0, 0, 0.23) 0px 3px 6px;
       ">
       <form class="px-5 pb-10 pt-6">
         <div class="mb-10 text-center">
           <h1 class="font-semibold text-[16px]">Have an Enquiry?</h1>
           <p class="text-[13px] text-start">
             Send us your questions or sales enquiries so we can get you to
             the right people, as soon as possible.
           </p>
         </div>
         <div class="relative z-0 w-full mb-6 group">
           <input type="text" name="name" id="name"
             class="block px-2 py-1 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none   focus:outline-none focus:ring-0 focus:border-blue-600 peer font-[13px]"
             placeholder="" required />
           <label for="name"
             class="peer-focus:font-medium absolute text-sm text-gray-500  duration-300 transform -translate-y-6 scale-90 top-2 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600  peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
             Full Name
           </label>
         </div>

         <div class="relative z-0 w-full mb-6 group">
           <input type="text" name="company" id="company"
             class="block px-2 py-1 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none   focus:outline-none focus:ring-0 focus:border-blue-600 peer font-[13px]"
             placeholder="" />
           <label for="company"
             class="peer-focus:font-medium absolute text-sm text-gray-500  duration-300 transform -translate-y-6 scale-90 top-2 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600  peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
             Company Name
           </label>
         </div>
         <div class="relative z-0 w-full mb-6 group">
           <input type="text" name="phone" id="phone"
             class="block px-2 py-1 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none   focus:outline-none focus:ring-0 focus:border-blue-600 peer font-[13px]"
             placeholder="" required />
           <label for="phone"
             class="peer-focus:font-medium absolute text-sm text-gray-500  duration-300 transform -translate-y-6 scale-90 top-2 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600  peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
             Phone
           </label>
         </div>

         <div class="relative z-0 block w-full mb-6 group">
           <input type="text" name="email" id="email"
             class="block px-2 py-1 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none   focus:outline-none focus:ring-0 focus:border-blue-600 peer font-[13px]"
             placeholder="" required />
           <label for="email"
             class="peer-focus:font-medium absolute text-sm text-gray-500  duration-300 transform -translate-y-6 scale-90 top-2 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600  peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
             Email
           </label>
         </div>

         <div class="relative z-0 block w-full mb-6 group">
           <!-- <textarea
             type="text"
             name="text"
             id="text"
             class="block px-2 py-1 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none   focus:outline-none focus:ring-0 focus:border-blue-600 peer font-[13px]"
             placeholder="fff"
           /> -->
           <label for="text"
             class="peer-focus:font-medium absolute text-sm text-gray-500  duration-300 transform -translate-y-6 scale-90 top-2 -z-10 origin-[0] peer-focus:left-0 peer-focus:text-blue-600  peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">
             Text
           </label>
           <textarea type="text" name="text" id="text"
             class="block px-2 py-1 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none   focus:outline-none focus:ring-0 focus:border-blue-600 peer font-[13px]"
             placeholder="Your message"></textarea>
         </div>

         <div class="text-center">
           <button type="submit"
             class="group relative w-40 py-1 overflow-hidden text-[13px] font-semibold rounded-lg bg-gradient-to-r from-[#0c386f] to-[#0f54a8] text-lg shadow">
             <div
               class="absolute inset-0 w-0 bg-gradient-to-r to-[#1c9ad7] from-[#0a6ea0] transition-all duration-[250ms] ease-out group-hover:w-full">
             </div>
             <span class="relative text-white text-base">Send</span>
           </button>
         </div>
       </form>
     </div>
     </div>
   </div>
 </section>

 <!-- ============= FAQ =============== -->
 <div class="text-center mb-10 mt-24 w-11/12 mx-auto">
   <!-- Container for demo purpose -->
   <div class="2xl:mx-auto md:py-6 py-5">
     <!--- more free and premium Tailwind CSS components at https://tailwinduikit.com/ --->
       <h2 class="font-semibold lg:text-4xl text-3xl">Frequently Asked Questions</h2>
       <div class="md:mt-16 mt-8">
           {{-- flex md:flex-row flex-col  --}}
           <div class="w-full md:mt-0 sm:mt-14 mt-10">
               <!-- Shipping Section -->
               <div>
                   <div class="flex justify-between items-center cursor-pointer">
                       <h3 class="font-semibold text-xl">Shipping</h3>
                       <button aria-label="too" class="text-gray-800 cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-800" onclick="openAnsSection(1)">
                           <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                               <path id="path1" class="" d="M10 4.1665V15.8332" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
                               <path d="M4.16602 10H15.8327" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                       </button>
                   </div>
                   <p id="para1" class="hidden font-normal text-base leading-6 text-gray-600 mt-4">We are covering every major country worldwide. The shipment leaves from US as it is our headquarter. Some extra information you probably need to add here so that the customer is clear of their wanted expectations.</p>
               </div>

               <hr class="my-7 bg-gray-200" />

               <!-- Returns Section -->

               {{-- <div>
                   <div class="flex justify-between items-center cursor-pointer">
                       <h3 class="font-semibold text-xl dark:text-white  leading-5 text-gray-800">Returns</h3>
                       <button aria-label="too" class="text-gray-800 cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-800" onclick="openAnsSection(2)">
                           <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                               <path id="path2" class="" d="M10 4.1665V15.8332" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
                               <path d="M4.16602 10H15.8327" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                       </button>
                   </div>
                   <p id="para2" class="hidden font-normal text-base leading-6 text-gray-600 mt-4 w-11/12">We are covering every major country worldwide. The shipment leaves from US as it is our headquarter. Some extra information you probably need to add here so that the customer is clear of their wanted expectations.</p>
               </div>

               <hr class="my-7 bg-gray-200" /> --}}

           </div>
       </div>
     </div>
   <!-- Container for demo purpose -->
 </div>
@endsection