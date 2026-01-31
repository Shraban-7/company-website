@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Show Course Instructor</h1>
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
                    show Category
                    <a class="btn btn-info" href="{{route('course-instructor.index')}}">List</a>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">Name:</h4>
                        <h4 class="col-sm-9">{{$courseInstructor->name}}</h4>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">Phone:</h4>
                        <h4 class="col-sm-9">{{$courseInstructor->phone}}</h4>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">Address:</h4>
                        <h4 class="col-sm-9">{{$courseInstructor->address}}</h4>
                    </div>
                    <div class="row mb-3">
                        <h4 class="col-sm-3">Designation:</h4>
                        <h4 class="col-sm-9">{{$courseInstructor->designation}}</h4>
                    </div>
                    <div class="row">
                        <h4 class="col-sm-3">Image:</h4>
                        <div class="col-sm-9"> <img src="/storage/course/instructor/{{$courseInstructor->image}}" alt="image" width="200px" height="250px"></div>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection