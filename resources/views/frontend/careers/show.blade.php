@extends('frontend.layouts.app')
@section('title', $jobinformation->title)
@section('content')

@if ($errors->any())
<div id='alerts' class="fixed bottom-0 right-0 m-3 w-1/3 bg-red-500 text-white p-4 rounded-lg shadow-lg">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if(session('success'))
<div id="alerts" class="fixed bottom-0 right-0 m-3 w-1/3 bg-green-500 text-white p-4 rounded-lg shadow-lg">
    {{ session('success') }}
</div>
@endif


<main>
    <section class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center" style="
        background-image: url(https://images.pexels.com/photos/1416530/pexels-photo-1416530.jpeg);
      ">
        <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold" style="background: linear-gradient(181deg, #05162a, #000000a1)">
            {{$jobinformation->title}}
        </h1>
    </section>


    <section class="mt-14 mb-8">
        <div class="max-w-6xl w-11/12 mx-auto grid grid-cols-3 gap-10">
            <div class="mb-4 col-span-3 md:col-span-2 md:mr-8">

                <div class="text-center mb-5 mt-10">
                    <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl capitalize">

                        <span class="animated_text">{{$jobinformation->title}}</span><span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                    </h1>
                </div>


                <div class="w-11/12 max-w-3xl mx-auto mb-12">
                    <p class="text-center text-sm">{{$jobinformation->description}}</p>
                </div>

                <h1 class="font-semibold text-base mb-2">Responsibilities:</h1>
                <ul class="mb-4">
                    @foreach($jobinformation->responsibilities as $responsibility)
                    <li class="flex items-center text-sm mb-1">
                        <i class="fa-solid fa-hand-point-right w-4 h-4 text-base mr-1.5 text-[#0c386f] flex-shrink-0"></i>
                        {{ $responsibility }}
                    </li>
                    @endforeach

                </ul>

                <h1 class="font-semibold text-base mb-2">Requirements:</h1>
                <ul class="mb-4">
                    @foreach($jobinformation->requirements as $requirement)
                    <li class="flex items-center text-sm mb-1">
                        <i class="fa-solid fa-hand-point-right w-4 h-4 text-base mr-1.5 text-[#0c386f] flex-shrink-0"></i>
                        {{$requirement}}
                    </li>
                    @endforeach
                </ul>

                <h1 class="font-semibold text-base mb-2">Facilities:</h1>
                <ul class="mb-4">

                    @foreach($jobinformation->facilities as $facility)
                    <li class="flex items-center text-sm mb-1">
                        <i class="fa-solid fa-hand-point-right w-4 h-4 text-base mr-1.5 text-[#0c386f] flex-shrink-0"></i>
                        {{ $facility }}
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-span-3 md:col-span-1 md:pt-20 wow fadeInUp">
                <form class="border border-1 rounded p-5 bg-white shadow-sm" action="{{route('careers.apply', $jobinformation->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <h3 class="mb-3 font-bold w-full text-center text-xl ">Apply Now</h3>
                    <div class="grid md:grid-cols-2 md:gap-6 mb-5">
                        <div>
                            <x-form-label>First Name</x-form-label>
                            <x-input name="first_name" type="text" required />
                        </div>
                        <div>
                            <x-form-label>Last Name</x-form-label>
                            <x-input name="last_name" type="text" required />
                        </div>
                    </div>

                    <div class="mb-5">
                        <x-form-label>Email</x-form-label>
                        <x-input name="email" type="email" required />
                    </div>

                    <div class="mb-5">
                        <x-form-label>Phone</x-form-label>
                        <x-input name="phone" type="text" required />
                    </div>

                    <div class="mb-5">
                        <x-form-label>Upload CV/Resume</x-form-label>
                        <x-file-input name="resume" required />
                    </div>

                    <div class="mb-5">
                        <x-form-label>Address</x-form-label>
                        <x-textarea placeholder="Your present address..." name="address" required />
                    </div>

                    <x-button type="submit">Apply to this job</x-button>
                </form>
            </div>
        </div>

    </section>
    <!-- floating buttons -->
    <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">
        <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?" class="scl_link whatsapp_link" target="_blank">
            <img src="{{asset('ui/frontend/assets/images/whatsapp.png')}}" alt="" class="w-[45px]" />
        </a>
        <a href="tg://resolve?domain=spinnertechbd" target="_blank">
            <img src="{{asset('ui/frontend/assets/images/telegram.png')}}" alt="" class="w-[45px]" />
        </a>
        <a href="https://m.me/spinnertechlimited" target="_blank">
            <img src="{{asset('ui/frontend/assets/images/messenger.png')}}" alt="" class="w-[45px]" />
        </a>
    </div>

</main>
<script>
    setTimeout(function() {
        var element = document.getElementById('alerts');
        element.parentNode.removeChild(element);
    }, 7000); // 5000 milliseconds = 5 seconds
</script>
@endsection