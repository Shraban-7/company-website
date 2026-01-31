@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Show Job Applications</h1>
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
                    Show Job Application
                    <a class="btn btn-info" href="{{ route('jobapplication.index') }}">Home</a>
                </div>
                <div class="card-body">
                    <p><strong>Job TItle:</strong> {{$jobapplication->job_informations->title}}</p>
                    <p><strong>Name:</strong> {{ $jobapplication->first_name }} {{ $jobapplication->last_name }}</hp>
                    <p><strong>Email:</strong> {{ $jobapplication->email }}</p>
                    <p><strong>Phone:</strong> {{ $jobapplication->phone }}</p>
                    <p><strong>Address:</strong> {{ $jobapplication->address }}</p>
                    <p><strong>Resume:</strong></p>
                    <!-- <a href="{{ asset('storage/' . $jobapplication->resume) }}" target="_blank">View Resume</a> -->
                    <iframe src="{{ asset('storage/' . $jobapplication->resume) }}" width="100%" height="500"></iframe>
                </div>
            </div>
        </div>
    </section>
</div>


@endsection