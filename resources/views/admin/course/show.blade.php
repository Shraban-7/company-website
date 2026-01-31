@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Show Course</h1>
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
        <div class="col-12 col-lg12 col-xxl-9 d-flex">
            <div class="card flex-fill">
                <div class="card-header">
                    Show Courses
                    <a class="btn btn-info" href="{{route('course.index')}}">List</a>

                    <h1>{{ $course->title }}</h1>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Category:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->courseCategory->title }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Type:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->courseType->title }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Venue:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->courseVenue->name }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Instructor:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->courseInstructor->name }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Price:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->price }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Discount Price:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->discount_price }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Short Message:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->short_message }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Start Date:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->start_date }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>End Date:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->end_date }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Total Hours:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->total_hours }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Last Date of Registration:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->last_date_of_registration }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Available Seat:</strong>
                        </h4>
                        <p class="col-sm-9">{{ $course->available_seat }}</p>
                        <hr>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">
                            <storng>Curriculum:</strong>
                        </h4>
                        <div class="col-sm-9">
                            {!! $course->curriculum !!}
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection