@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add Course Instructor</h1>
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
            <form action="{{route('course-instructor.store')}}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="mb-3 row">
                    <label for="inputName" class="col-sm-3 col-form-label">
                        Instructor Name
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputName" name="name" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputPhone" class="col-sm-3 col-form-label">
                        Instructor Phone
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputPhone" name="phone" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputDesignation" class="col-sm-3 col-form-label">
                        Instructor Designation
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputDesignation" name="designation" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputAddress" class="col-sm-3 col-form-label">
                        Instructor Address
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputAddress" name="address" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputImage" class="col-sm-3 col-form-label">
                        Picture
                    </label>
                    <div class="col-sm-9">
                        <input type="file" class="form-control" id="inputImage" name="image" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-sm-9 offset-3">
                        <button type="submit" class="btn btn-info">
                            Submit
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </section>
</div>

@endsection