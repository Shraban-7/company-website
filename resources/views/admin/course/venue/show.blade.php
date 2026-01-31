@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Show Course Venue</h1>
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
                    <a class="btn btn-info" href="{{route('course-venue.index')}}">List</a>
                    <div class="row mb-3">
                        <h2 class="col-sm-3">Name:</h2>
                        <h2 class="col-sm-9">{{$courseVenue->name}}</h2>
                    </div>
                    <div class="row mb-3">
                        <h2 class="col-sm-3">Address:</h2>
                        <h2 class="col-sm-9">{{$courseVenue->address}}</h2>
                    </div>
                    <div class="row mb-3">
                        <h2 class="col-sm-3">Link:</h2>
                        <h2 class="col-sm-9">{{$courseVenue->map_link}}</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection