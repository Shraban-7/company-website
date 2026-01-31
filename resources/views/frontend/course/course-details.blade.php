@extends('frontend.layouts.app')
@section('title', 'Course')
@section('content')

<main>
    <section>
        <div class="relative overflow-hidden bg-cover bg-center bg-no-repeat p-12 text-center" style="background-image: url('{{ asset('/storage/course/' . $course->banner) }}'); height: 410px">
            <div class="absolute bottom-0 left-0 right-0 top-0 h-full w-full overflow-hidden bg-fixed" style="background-color: rgba(0, 0, 0, 0.7)">

                <div class="absolute top-0 left-0 right-0 bottom-0 flex items-center justify-center z-10 flex-col">
                    <div class="grid grid-rows-2">
                        <!-- section 1 -->
                        <div class="grid row-span-12 md:row-span12 grid-cols-12 gap-4">
                            <div class="col-span-12 md:col-span-3">
                                <img src="{{ asset('/storage/course/' . $course->banner) }}" alt="img" style="height:150px;width:250px">
                            </div>
                            <div class="col-span-12 md:col-span-9 flex justify-center items-center">
                                <div>
                                    <h2 class="text-3xl font-bold text-white">{{$course->title}}</h2>
                                    <h3 class="text-2xl font-bold text-white">{{$course->prefix}}</h3>
                                    <p class="text-lg text-white">{{$course->long_description}}</p>
                                </div>
                            </div>
                        </div>

                        <!-- section 2 -->
                        <div class="grid row-span-12 md:row-span12 grid-cols-12 gap-4 py-3 rounded" style="background-color: rgba(0, 0, 0, 0.7)">

                            <div class="md:col-span-1 text-white"></div>
                            <div class="col-span-12 md:col-span-5 text-white">
                                <div>
                                    <p class="text-start font-bold text-xl">Course At A Glance</p>
                                    <p class="text-start"><span class="font-bold">Dyration :</span> {{ \Carbon\Carbon::parse($course->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($course->end_date)->format('d M Y') }}</p>
                                    <p class="text-start"><span class="font-bold">No. of Classes/ Sessions :</span> 
                                        {{$course->num_of_classes}}
                                    </p>
                                    <p class="text-start"><span class="font-bold">Total Hours :</span> {{ $course->total_hours }}</p>
                                    <p class="text-start"><span class="font-bold">Last Date of Registration :</span> {{ \Carbon\Carbon::parse($course->last_date_of_registration)->format('d M Y') }}</p>
                                    <p class="text-start"><span class="font-bold">Class Schedule :</span>
                                        @php
                                        $scheduleArray = json_decode($course->schedule, true);
                                        $formattedSchedule = '';
                                        foreach ($scheduleArray as $day => $times) {
                                        $formattedSchedule .= $day . ' - ' . implode(' - ', $times) . ' | ';
                                        }
                                        $formattedSchedule = rtrim($formattedSchedule, ' | ');
                                        echo $formattedSchedule;
                                        @endphp
                                    </p>
                                    <p class="text-start"><span class="font-bold">Venue :</span> {{ $venue ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-span-12 md:col-span-5 text-white">
                                <p class="text-start">Price: Tk. {{ $course->price - $course->discount_price}}</p>
                                <p class="text-start">{{ $course->short_message ?? 'N/A' }}</p>
                                <a href="{{route('course.registration-form',['id'=>$course->id])}}">
                                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex justify-start mt-5">
                                        Enroll Now
                                    </button>
                                </a>
                            </div>
                            <div class="md:col-span-1 text-white"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <section>
        <div class="max-w-6xl w-11/12 mx-auto grid grid-cols-12 mt-10 mb-10 gap-5">
            <div class="col-span-12 md:col-span-9 shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-4">


                <h1 class="underline mb-2 text-lg">Course Curriculum/ Classes</h1>
                <div>
                    {!! str_replace(
                    ['<h2>', '</h2>', '<p>', '</p>'],
                    ['<h2 style="font-size: 1.2rem; font-weight:bold;">', '</h2>', '<ul class="list-disc ml-6">
                        <li class="mb-1">', '</li>
                    </ul>'],
                    $course->curriculum
                    ) !!}

                </div>

            </div>
            <div class="col-span-12 md:col-span-3">
                <div class="card shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-3 mb-5 rounded">
                    <h2 class="text-xl text-bod text-green-500">Class Start</h2>
                    <h3 class="text-center">{{ \Carbon\Carbon::parse($course->start_date)->format('d M Y') }}</h3>
                </div>
                <div class="card shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-3 mb-5 rounded">
                    <h2 class="text-xl text-bod text-green-500">Available Seat</h2>
                    <h3 class="text-center">{{$course->available_seat}} / {{$course->total_seat}}</h3>
                </div>
                <div class="card shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-3 mb-5 rounded">
                    <h2 class="text-xl text-bod text-green-500">Training Venue</h2>
                    <h3 class="text-center">{{$venue}}</h3>
                </div>
                <div class="card shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-3 mb-5 rounded">
                    <h2 class="text-xl text-bod text-green-500">Course Instructor</h2>
                    <img src="{{ asset('/storage/course/instructor/' . $instructor->image) }}" alt="">
                    <h3 class="text-center">{{$instructor->name}}</h3>
                </div>
            </div>
        </div>
    </section>
</main>



@endsection