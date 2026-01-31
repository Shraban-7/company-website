@extends('admin.layouts.app')
@section('main')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Course</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">DataTables</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="container-fluid p-0">
            <form action="{{route('course.update',['course'=>$course->id])}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('patch')

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Title
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputTitle" name="title" value="{{ $course->title }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputPrefix" class="col-sm-3 col-form-label">
                        Prefix
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputPrefix" name="prefix" value="{{ $course->prefix }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputShortDescription" class="col-sm-3 col-form-label">
                        Short Description
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputShortDescription" name="short_description" value="{{ $course->short_description }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputLongDescription" class="col-sm-3 col-form-label">
                        Long Description
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputLongDescription" name="long_description" value="{{ $course->long_description }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputPrice" class="col-sm-3 col-form-label">
                        Price
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputPrice" name="price" value="{{ $course->price }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputDiscountPrice" class="col-sm-3 col-form-label">
                        Discount Price
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputDiscountPrice" name="discount_price" value="{{ $course->discount_price }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputStartDate" class="col-sm-3 col-form-label">
                        Start Date
                    </label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" id="inputStartDate" name="start_date" value="{{ $course->start_date ? date('Y-m-d', strtotime($course->start_date)) : '' }}">


                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputEndDate" class="col-sm-3 col-form-label">
                        End Date
                    </label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" id="inputEndDate" name="end_date" value="{{ $course->end_date ? date('Y-m-d', strtotime($course->end_date)) : '' }}">

                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputNumOfClasses" class="col-sm-3 col-form-label">
                        Num of Classes
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputNumOfClasses" name="num_of_classes" placeholder="Number of Classes" value="{{ $course->num_of_classes }}" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTotalHours" class="col-sm-3 col-form-label">
                        Total Hours
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputTotalHours" name="total_hours" value="{{ $course->total_hours }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputLastDateRegistration" class="col-sm-3 col-form-label">
                        Last Date Of Registration
                    </label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" id="inputLastDateRegistration" name="last_date_of_registration" value="{{ $course->last_date_of_registration ? date('Y-m-d', strtotime($course->last_date_of_registration)) : '' }}">

                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTotalSeat" class="col-sm-3 col-form-label">
                        Total Seat
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputTotalSeat" name="total_seat" value="{{ $course->total_seat }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputCategory" class="col-sm-3 col-form-label">
                        Category
                    </label>
                    <div class="col-sm-9">
                        <select name="category_id" class="form-select" aria-label="Category select">
                            @foreach ($courseCategories as $category)
                            <option value="{{ $category->id }}" {{$course->category_id === $category->id ? 'selected' : '' }}>
                                {{ $category->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Type
                    </label>
                    <div class="col-sm-9">
                        <select name="type_id" class="form-select" aria-label="Type select">
                            <!-- <option selected>Open this select menu</option> -->
                            @foreach ($courseTypes as $type)
                            <option value="{{ $type->id }}" {{$course->type_id === $type->id ? 'selected' : '' }}>{{ $type->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Venue
                    </label>
                    <div class="col-sm-9">
                        <select name="venue_id" class="form-select" aria-label="Venue select">
                            <!-- <option selected>Open this select menu</option> -->
                            @foreach ($courseVenues as $venue)
                            <option value="{{ $venue->id }}" {{$course->venue_id === $venue->id ? 'selected' : '' }}>{{ $venue->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Instructor
                    </label>
                    <div class="col-sm-9">
                        <select name="instructor_id" class="form-select" aria-label="Instructor select">
                            <!-- <option selected>Open this select menu</option> -->
                            @foreach ($courseInstructors as $instructor)
                            <option value="{{ $instructor->id }}" {{$course->instructor_id === $instructor->id ? 'selected' : '' }}>{{ $instructor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="schedule" class="col-sm-3 form-label">Course Schedule</label>
                    <div class="schedule-entries col-sm-9">
                        <div class="row">
                            <div class="col-sm-1"></div>
                            <div class="col-sm-3">Day</div>
                            <div class="col-sm-2">Start Time</div>
                            <div class="col-sm-2">End Time</div>
                        </div>
                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                        <div class="schedule-entry row">
                            <input class="col-sm-1" type="checkbox" name="schedule[{{ $day }}][selected]" value="1" {{ isset(json_decode($course->schedule, true)[$day]) ? 'checked' : '' }}>
                            <label class="col-sm-3" for="schedule[{{ $day }}][selected]">{{ $day }}</label>
                            <input class="col-sm-2" type="time" class="form-control" name="schedule[{{ $day }}][start_time]" value="{{ isset(json_decode($course->schedule, true)[$day]) ? json_decode($course->schedule, true)[$day][0] : '' }}">
                            <input class="col-sm-2" type="time" class="form-control" name="schedule[{{ $day }}][end_time]" value="{{ isset(json_decode($course->schedule, true)[$day]) ? json_decode($course->schedule, true)[$day][1] : '' }}">
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Course Curriculum
                    </label>
                    <div class="col-sm-9">
                        <div id="quill-editor"></div>
                        <input type="hidden" name="curriculum" id="content-input" value="{{$course->curriculum}}">
                        <!-- {{print_r($course->curriculum)}} -->
                    </div>
                </div>


                <div class="mb-3 row">
                    <label for="inputBanner" class="col-sm-3 col-form-label">
                        Banner
                    </label>
                    <div class="col-sm-6">
                        @if ($course->banner)
                        <img id="banner-preview" src="{{ asset('/storage/course/' . $course->banner) }}" alt="Course Banner" class="img-fluid">
                        @else
                        <img id="banner-preview" src="" alt="Course Banner" class="img-fluid" style="display: none;">
                        @endif
                        <input type="file" class="form-control" id="inputBanner" name="banner" onchange="previewBanner()">
                    </div>
                </div>


                <div class="mb-3 row">
                    <div class="col-sm-9 offset-3">
                        <button type="submit" class="btn btn-info">
                            Submit
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </section>
</div>


<script>
    function previewBanner() {
        const inputBanner = document.getElementById('inputBanner');
        const bannerPreview = document.getElementById('banner-preview');

        if (inputBanner.files && inputBanner.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                bannerPreview.src = e.target.result;
                bannerPreview.style.display = 'block'; // Show the image
            };

            reader.readAsDataURL(inputBanner.files[0]);
        } else {
            bannerPreview.src = '';
            bannerPreview.style.display = 'none'; // Hide the image
        }
    }
</script>

<script>
    // Retrieve the JSON-encoded curriculum data from the input field
    // var curriculumData = JSON.parse(document.getElementById('content-input').value);
    // console.log($course->curriculum);

    // Initialize Quill with a placeholder
    var quill = new Quill('#quill-editor', {
        modules: {
            toolbar: [
                [{
                    header: [2, false]
                }],
            ]
        },
        placeholder: 'Class Title : use Heading1, _____ Normal/bullet list: Class Topics',
        theme: 'snow'
    });

    // Populate the Quill editor with the curriculum data
    quill.clipboard.dangerouslyPasteHTML(<?php echo json_encode($course->curriculum); ?>);
    // quill.setContents();

    quill.on('text-change', function() {
        var content = quill.root.innerHTML;
        document.getElementById('content-input').value = content;
    });
</script>
@endsection