@extends('admin.layouts.app')
@section('main')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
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
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Client Review</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">General Form</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- left column -->
                <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Client Review</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form method="POST" action="{{ route('review.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body row">
                                <div class="form-group col-sm-6">
                                    <input type="text" name="name" class="form-control m-2" placeholder="Enter Client Name">
                                </div>

                                <div class="form-group col-sm-6">
                                    <input type="text" name="rating" class="form-control m-2" placeholder="Enter rating">
                                </div>

                                <div class="form-group col-sm-6">
                                    <input type="text" name="review" class="form-control m-2" placeholder="Enter review">
                                </div>

                                <div class="form-group col-sm-6">
                                    <input type="file" name="icon" class="form-control m-2">
                                </div>

                            </div>
                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary ml-3">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!--/.col (right) -->
            </div>
            <!-- /.row -->

            <div class="row d-flex justify-content-center">
                @foreach ($reviews as $review)
                <div class="col-sm-4 m-3 p-3 shadow p-3 mb-5 bg-body rounded">
                    <p>{{ $review->name }}</p>
                    <p>{{ $review->rating }}</p>
                    <p>{{ $review->review }}</p>
                    <p><img src="{{ asset('storage/common/review/'.$review->icon) }}" alt="" width="200px" height="200px"></p>
                </div>
                @endforeach
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection