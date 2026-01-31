@extends('frontend.layouts.app')
@section('title', 'Courses')
@section('content')

    </main>
    <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center"
        style="
        background-image: url(https://images.pexels.com/photos/1416530/pexels-photo-1416530.jpeg);
      ">
      <div></div>
        <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold"
            style="background: linear-gradient(181deg, #05162a, #000000a1)">
            {{ $title }} Courses
        </h1>
        {{-- <h4 class="text-center h-full w-full text-green-500 flex justify-center items-center text-2xl font-semibold"
            style="background: linear-gradient(181deg, #05162a, #000000a1)">{{ $type }}</h4> --}}
    </div>
    
    <div class="w-11/12 max-w-6xl mx-auto mt-16 mb-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">

            @foreach ($categoryWise as $course)
                <div class="wow fadeInUp shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-3 mb-1 rounded">
                    <a href="{{ route('courseShow', ['id' => $course->id]) }}">
                        <img src="{{ asset('/storage/course/' . $course->banner) }}" alt="" />
                        <span
                            class="uppercase inline-block bg-white border border-[#37A001] text-[#37A001] text-[11px] px-3 py-1 rounded font-semibold mt-2">{{ $course->courseType->title }}</span>
                        <a href="#" class="font-semibold my-2 block">{{ $course->prefix }} On {{ $course->title }}</a>
                        <p class="text-gray-400 italic text-sm mb-2">
                            {{ \Carbon\Carbon::parse($course->start_date)->format('d M') }} -
                            {{ \Carbon\Carbon::parse($course->end_date)->format('d M Y') }}
                        </p>
                        <p class="text-gray-400 italic text-sm mb-2">
                            Total Hours: {{ $course->total_hours }}
                        </p>
                    </a>
                    <hr>
                    <div class="div flex justify-between pt-1">
                        <div class="col">Fee: {{ $course->price - $course->discount_price }} Tk.</div>
                        <a href="{{ route('courseShow', ['id' => $course->id]) }}">
                            <div class="col text-green-500">Enroll Now</div>
                        </a>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
    </main>
@endsection
