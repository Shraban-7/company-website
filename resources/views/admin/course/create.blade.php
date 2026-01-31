@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Course</h1>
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
            <form id="course-form" action="{{route('course.store')}}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Title
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputTitle" placeholder="eg. Php With Laravel Framework" name="title" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputPrefix" class="col-sm-3 col-form-label">
                        Prefix
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputPrefix" placeholder="eg. Post Graduate/ Certified Training" name="prefix" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputShortDescription" class="col-sm-3 col-form-label">
                        Short Description
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputShortDescription" placeholder="Short Descriptions" name="short_description" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputLongDescription" class="col-sm-3 col-form-label">
                        Long Description
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputLongDescription" name="long_description" placeholder="Long Description" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputPrice" class="col-sm-3 col-form-label">
                        Price
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputPrice" name="price" placeholder="Price" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputDiscountPrice" class="col-sm-3 col-form-label">
                        Discount Price
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputDiscountPrice" name="discount_price" placeholder="Discount Price" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputStartDate" class="col-sm-3 col-form-label">
                        Course Duration
                    </label>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" id="inputStartDate" name="start_date" value="" required>
                    </div>
                    <div class="col-sm-1 text-center">TO</div>
                    <div class="col-sm-4">
                        <input type="date" class="form-control" id="inputEndDate" name="end_date" value="" required>
                    </div>
                </div>

                <!-- <div class="mb-3 row">
                <label for="inputEndDate" class="col-sm-3 col-form-label">
                    End Date
                </label>
                <div class="col-sm-9">
                    <input type="date" class="form-control" id="inputEndDate" name="end_date" value="" required>
                </div>
            </div> -->

                <div class="mb-3 row">
                    <label for="inputNumOfClasses" class="col-sm-3 col-form-label">
                        Num of Classes
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputNumOfClasses" name="num_of_classes" placeholder="Number of Classes" value="" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="inputTotalHours" class="col-sm-3 col-form-label">
                        Total Hours
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputTotalHours" name="total_hours" placeholder="Total Hours of Course" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputLastDateRegistration" class="col-sm-3 col-form-label">
                        Last Date Of Registration
                    </label>
                    <div class="col-sm-9">
                        <input type="date" class="form-control" id="inputLastDateRegistration" name="last_date_of_registration" value="" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTotalSeat" class="col-sm-3 col-form-label">
                        Total Seat
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputTotalSeat" name="total_seat" placeholder="No. of Seat" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Category Name
                    </label>
                    <div class="col-sm-9">
                        <select name="category_id" class="form-select" aria-label="Category select">
                            @foreach ($courseCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Type Name
                    </label>
                    <div class="col-sm-9">
                        <select name="type_id" class="form-select" aria-label="Type select">
                            @foreach ($courseTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->title }}</option>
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
                            @foreach ($courseVenues as $venue)
                            <option value="{{ $venue->id }}">{{ $venue->name }}</option>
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
                            @foreach ($courseInstructors as $instructor)
                            <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputBanner" class="col-sm-3 col-form-label">
                        Banner
                    </label>
                    <div class="col-sm-6">
                        <input type="file" class="form-control" id="inputBanner" name="banner" value="">
                    </div>
                    <div class="col-sm-3">
                        <img src="" alt="">
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="schedule" class="col-sm-3 form-label">Course Schedule</label>
                    <div class="schedule-entries col-sm-9">
                        <div class="row">
                            <div class="col-sm-1"></div>
                            <div class="col-sm-3">Day</div>
                            <div class="col-sm-2">Start Time</div>
                            <div class="col-sm-2">End Ttime</div>
                        </div>
                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                        <div class="schedule-entry row">
                            <input class="col-sm-1" type="checkbox" name="schedule[{{ $day }}][selected]" value="1">
                            <label class="col-sm-3" for="schedule[{{ $day }}][selected]">{{ $day }}</label>
                            <input class="col-sm-2" type="time" class="form-control" name="schedule[{{ $day }}][start_time]">
                            <input class="col-sm-2" type="time" class="form-control" name="schedule[{{ $day }}][end_time]">
                        </div>
                        @endforeach
                    </div>
                </div>


                <div class="mb-3 row">
                    <label for="inputTitle" class="col-sm-3 col-form-label">
                        Course Curriculumn
                    </label>
                    <div class="col-sm-9">
                        <div id="quill-editor"></div>
                        <input type="hidden" name="curriculum" id="content-input">
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-sm-9 offset-sm-3">
                        <button type="submit" class="btn btn-info w-100">
                            Submit
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </section>
</div>


<script>
    var quill = new Quill('#quill-editor', {
        modules: {
            toolbar: [
                [{
                    header: [2, false]
                }],
                // [{
                //     list: "bullet"
                // }]
            ]
        },
        placeholder: 'Class Title : use Heading1, _____ Normal/bullet list: Class Topics',
        theme: 'snow' // or 'bubble'
    });

    quill.on('text-change', function() {
        var content = quill.root.innerHTML;
        document.getElementById('content-input').value = content;
    });
</script>
@endsection