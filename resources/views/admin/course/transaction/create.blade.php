@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add Trnasaction Information</h1>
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
            <form action="{{route('course-transaction.store')}}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="mb-3 row">
                    <label for="inputDesignation" class="col-sm-3 col-form-label">
                        Transaction Method
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputDesignation" name="transaction_method" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputAddress" class="col-sm-3 col-form-label">
                        Phone Number
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputAddress" name="to_number" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputAddress" class="col-sm-3 col-form-label">
                        Email
                    </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="inputAddress" name="email" value="">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="inputImage" class="col-sm-3 col-form-label">
                        Picture
                    </label>
                    <div class="col-sm-9">
                        <input type="file" class="form-control" id="inputImage" name="transaction_image" value="">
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