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

<div class="content-wrapper overflow-x-hidden">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Job Applications</h1>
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
                                <h5 class="card-title mb-0">Job Applications</h5>
                            </div>
                            <div class="col">
                                <h5 class="d-flex justify-content-center">Count</h5>
                            </div>
                            <div class="col">
                                <h5 class="pull-right d-flex justify-content-end">
                                    <!-- <a href="{{ route('jobapplication.create') }}">
                                    <button class="btn bg-success" style="color: white;">Create Application</button>
                                </a> -->
                                </h5>
                            </div>
                        </div>
                    </div>

                    <!-- <table class="table table-hover my-0" id="datatablesSimple"> -->
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Job</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Resume</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jobApplications as $key => $jobApplication)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td class="d-none d-xl-table-cell"> {{$jobApplication->job_informations->title}}</td>
                                <td class="d-none d-xl-table-cell">
                                    {{ $jobApplication->first_name }} {{ $jobApplication->last_name }}
                                </td>
                                <td class="d-none d-xl-table-cell">{{ $jobApplication->email }}</td>
                                <td class="d-none d-xl-table-cell">{{ $jobApplication->address }}</td>
                                <td class="d-none d-xl-table-cell">{{ $jobApplication->phone }}</td>
                                <td><a href="{{ asset('storage/' . $jobApplication->resume) }}" target="_blank">View PDF</a>
                                </td>
                                <td>
                                    <a class="btn btn-primary" href="{{ route('jobapplication.show', ['jobapplication' => $jobApplication->id]) }}">
                                        Show
                                    </a>
                                    <form style="display: inline" action="{{ route('jobapplication.destroy', ['jobapplication' => $jobApplication->id]) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this?')">Delete
                                        </button>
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