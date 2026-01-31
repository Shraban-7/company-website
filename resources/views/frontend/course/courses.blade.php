@extends('frontend.layouts.app')
@section('title', 'Courses')
@section('content')

<main>
    <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center" style="
        background-image: url(https://images.pexels.com/photos/1416530/pexels-photo-1416530.jpeg);
      ">
        <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold" style="background: linear-gradient(181deg, #05162a, #000000a1)">
            Our {{$type}} Courses
        </h1>
    </div>

    <div class="w-11/12 max-w-6xl mx-auto mt-16 mb-12">
        <!-- <h1 class="text-center mb-4 h2 text-success">Courses</h1> -->
        @foreach($categories as $category)
        @if(count($category->courses) > 0)
        <div class="flex justify-center items-center mb-3">
            {{-- <p></p> --}}
            <h4 class="font-semibold text-xl border-b-2 border-green-500">{{$category->title}}</h4>
            {{-- <a href="{{route('coursesShowByCategory',['id'=>$category->id])}}" class="text-[#37A001]">View All</a> --}}
        </div>

        <div class="grid grid-cols-1 mb-6 sm:grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">

            @foreach($category->courses as $course)
            <div class="wow fadeInUp shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-3 mb-1 rounded">
                <a href="{{route('courseShow',['id'=>$course->id])}}">
                    <img src="{{asset('/storage/course/'.$course->banner)}}" alt="" />
                    {{-- <span class="uppercase inline-block bg-white border border-[#37A001] text-[#37A001] text-[11px] px-3 py-1 rounded font-semibold mt-2">{{$course->courseType->title}}</span> --}}
                    <hr class="border-green-500">
                    <a href="#" class="font-semibold my-2 block">{{$course->prefix}} On {{$course->title}}</a>
                    <p class="text-gray-400 italic text-sm mb-2">
                        {{ \Carbon\Carbon::parse($course->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($course->end_date)->format('d M Y') }}
                    </p>
                    <p class="text-gray-400 italic text-sm mb-2">
                        Total Hours: {{$course->total_hours}}
                    </p>
                </a>
                <hr>
                <div class="div flex justify-between pt-1">
                    <div class="col">Fee: {{$course->price - $course->discount_price}} Tk.</div>
                    <a href="{{route('courseShow',['id'=>$course->id])}}">
                        <div class="col text-green-500">Enroll Now</div>
                    </a>

                </div>
            </div>
            @endforeach
        </div>
        {{-- <div class="flex items-center justify-center p-0 m-0">
            <a href="{{ route('coursesShowByCategory', ['id' => $category->id]) }}" class="text-[#37A001] flex items-center">
                More <i class="fa-solid fa-angles-down ml-1"></i>
            </a>
        </div>         --}}
        @endif
        @endforeach
    </div>
</main>
@endsection