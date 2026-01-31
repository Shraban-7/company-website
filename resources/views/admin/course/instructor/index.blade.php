@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Course Instructors</h1>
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
        <div class="row">
            <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">

                        <div class="row">
                            <div class="col">
                                <h5 class="card-title mb-0">Instructor</h5>
                            </div>
                            <div class="col">
                                <h5 class="d-flex justify-content-center">Total {{count($courseInstructors)}} Instructor</h5>
                            </div>
                            <div class="col">
                                <h5 class="pull-right d-flex justify-content-end">
                                    <a href="{{route('course-instructor.create')}}">
                                        <button class="btn bg-success" style="color: white;">Create Instructor</button>
                                    </a>
                                </h5>
                            </div>
                        </div>
                    </div>

                    @if(session('message'))
                    <div class="alert alert_success" id="alert">
                        <span class="close" data-dismiss='alert'></span>
                        <strong style="color: green; padding-left:1rem">{{ session('message') }}</strong>
                    </div>
                    @endif


                    <table class="table table-hover my-0" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Picture</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courseInstructors as $key=>$courseInstructor)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td class="d-none d-xl-table-cell">{{$courseInstructor->name}}</td>
                                <td class="d-none d-xl-table-cell">{{$courseInstructor->phone}}</td>
                                <td><img src="/storage/course/instructor/{{ $courseInstructor->image }}" alt="img" style="width: 70px;height:70px"></td>
                                <td>
                                    <a class="btn btn-primary" href="{{route('course-instructor.show', ['course_instructor'=>$courseInstructor->id])}}">Show </a>
                                    <a class="btn btn-success" href="{{route('course-instructor.edit', ['course_instructor'=>$courseInstructor->id])}}">Edit </a>\
                                    <form style="display: inline" action="{{route('course-instructor.destroy', ['course_instructor'=>$courseInstructor->id])}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('are you really want to delete this')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

@endsection