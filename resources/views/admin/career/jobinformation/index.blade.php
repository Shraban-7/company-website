@extends('admin.layouts.app')
@section('main')
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Job Information</h1>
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
                                <h5 class="card-title mb-0">Job Information</h5>
                            </div>
                            <div class="col">
                                <h5 class="d-flex justify-content-center">Count</h5>
                            </div>
                            <div class="col">
                                <h5 class="pull-right d-flex justify-content-end">
                                    <a href="{{route('information.create')}}">
                                        <button class="btn bg-success" style="color: white;">Create Job</button>
                                    </a>
                                </h5>
                            </div>
                        </div>



                    </div>
                    @if(session('error'))
                    <div class="alert alert_success" id="alert">
                        <span class="close" data-dismiss='alert'></span>
                        <strong style="color: green; padding-left:1rem">{{ session('message') }}</strong>
                    </div>
                    @endif
                    <table class="table table-bordered table-striped" id="example1">
                        <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Title</th>
                                <th>Employment Status</th>
                                <th>Environment</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jobInformations as $key=>$jobInformation)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td class="d-none d-xl-table-cell">{{$jobInformation->title}}</td>
                                <!-- <td><img src="/storage/jobInformation/{{$jobInformation->image}}" alt="jobInformation_img" style="width: 70px;height:70px"></td> -->
                                <td class="d-none d-xl-table-cell">{{$jobInformation->employment_status}}</td>
                                <td class="d-none d-xl-table-cell">{{$jobInformation->work_environment}}</td>
                                <td>
                                    @if ($jobInformation->status == 1)
                                    <span class="badge rounded-pill bg-success">Active</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Inactive</span>
                                    @endif
                                </td>


                                <td>

                                    <a class="btn btn-primary" href="{{route('information.show', ['information'=>$jobInformation->id])}}">Show </a>
                                    <a class="btn btn-success" href="{{route('information.edit', ['information'=>$jobInformation->id])}}">Edit </a>
                                    <form style="display: inline" action="{{route('information.destroy', ['information'=>$jobInformation->id])}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('are you really want to delete this')">Delete</button>

                                        @if ($jobInformation->status == 1)
                                        <a href="{{route('jobs.information.inactive',$jobInformation->id)}}" class="btn btn-primary" title="Inactive"><i class="fa-solid fa  fa-thumbs-up"></i></a>
                                        @else
                                        <a href="{{route('jobs.information.active',$jobInformation->id)}}" class="btn btn-primary" title="Active"><i class="fa-solid fa  fa-thumbs-down"></i></a>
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