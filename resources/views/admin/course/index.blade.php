@extends('admin.layouts.app')
@section('main')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Courses</h1>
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
                                <h5 class="card-title mb-0">Courses</h5>
                            </div>
                            <div class="col">
                                <h5 class="d-flex justify-content-center">Total {{count($courses)}} Courses</h5>
                            </div>
                            <div class="col">
                                <h5 class="pull-right d-flex justify-content-end">
                                    <a href="{{route('course.create')}}">
                                        <button class="btn bg-success" style="color: white;">Create Course</button>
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
                                <th>Price</th>
                                <th>Start Date</th>
                                <th>Available Seat</th>
                                <th>Banner</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courses as $key=>$course)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td class="d-none d-xl-table-cell">{{$course->title}}</td>
                                <td class="d-none d-xl-table-cell">{{$course->price}}</td>
                                <td class="d-none d-xl-table-cell">{{$course->start_date}}</td>
                                <td class="d-none d-xl-table-cell">{{$course->available_seat}}</td>
                                <td><img src="/storage/course/{{ $course->banner }}" alt="img" style="width: 70px;height:70px"></td>
                                <td>
                                    @if ($course->status == 1)
                                    <span class="badge rounded-pill bg-success">Active</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>

                                    <a class="btn btn-primary" href="{{route('course.show', ['course'=>$course->id])}}">Show </a>
                                    <a class="btn btn-success" href="{{route('course.edit', ['course'=>$course->id])}}">Edit </a>
                                    <form style="display: inline" action="{{route('course.destroy', ['course'=>$course->id])}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('are you really want to delete this')">Delete</button>

                                        @if ($course->status == 1)
                                        <a href="{{route('course.inactive',$course->id)}}" class="btn btn-primary" title="Inactive"><i class="fa-solid fa  fa-thumbs-up"></i></a>
                                        @else
                                        <a href="{{route('course.active',$course->id)}}" class="btn btn-primary" title="Active"><i class="fa-solid fa  fa-thumbs-down"></i></a>
                                        @endif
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