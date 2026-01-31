@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Show Job Information</h1>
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
                    Show Job Information
                    <a class="btn btn-info" href="{{ route('jobinformation.index') }}">Home</a>
                </div>
                <div class="card-body">
                    <h4>Title: {{ $jobinformation->title }}</h4>
                    <p><strong>Description:</strong><br> {{ $jobinformation->description }}</p>
                    <p><strong>Short Description:</strong><br> {{ $jobinformation->short_description }}</p>
                    <p><strong>Employment Status:</strong><br> {{ $jobinformation->employment_status }}</p>
                    <p><strong>Work Environment:</strong><br> {{ $jobinformation->work_environment }}</p>
                    <p><strong>Facilities:</strong></p>
                    {!! $jobinformation->facilities !!}
                    <p><strong>Responsibilities:</strong></p>
                    {!! $jobinformation->responsibilities !!}
                    <p><strong>Requirements:</strong></p>
                    {!! $jobinformation->requirements !!}
                </div>
            </div>
        </div>
    </section>
</div>


@endsection