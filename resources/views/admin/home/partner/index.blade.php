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
                    <h1>Service</h1>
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
                <div class="col-md-5">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Partner Information Form</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form method="POST" action="{{route('partner.store')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <label for="exampleInputEmail1">Partners</label>
                                <div class="form-group d-flex row">
                                    <input type="text" name="title" class="form-control m-2 col-sm-12" id="exampleInputEmail1" placeholder="Title">
                                    <input type="file" name="logo" class="form-control m-2 col-sm-12" id="exampleInputEmail1" value="">
                                </div>
                            </div>
                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Partner Information Table</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">#Sl</th>
                                        <th class="text-center">Title</th>
                                        <th class="text-center">Logo</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $sl = 1;
                                    @endphp
                                    @foreach ($partners as $partner)
                                    <tr>
                                        <td>{{$sl++}}</td>
                                        <td>{{$partner->title}}</td>
                                        <!-- <td>{{$partner->description}}</td> -->
                                        <td><img src="{{asset('storage/common/partner/'.$partner->logo)}}" alt="" height="50px" width="50px"></td>
                                        <td>
                                            <div class="d-flex justify-content-evenly">
                                                <!-- start edit -->
                                                <a class="btn btn-outline-primary" data-toggle="modal" data-target="#editModal{{ $partner->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <!-- edit modal -->
                                                <div class="modal fade" id="editModal{{ $partner->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $partner->id }}" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editModalLabel{{ $partner->id }}">Edit {{ $partner->title }}</h5>
                                                                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="{{route('partner.update',$partner->id)}}" enctype="multipart/form-data" method="POST">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <div class="card-body">
                                                                        <label for="exampleInputEmail1">Services</label>
                                                                        <div class="form-group d-flex row">
                                                                            <input type="text" name="title" class="form-control m-2 col-sm-12" id="exampleInputEmail1" placeholder="Title" value="{{$partner->title}}">
                                                                            <input type="file" name="logo" class="form-control m-2 col-sm-12" id="exampleInputEmail1" value="">
                                                                        </div>
                                                                    </div>
                                                                    <!-- /.card-body -->

                                                                    <div class="card-footer">
                                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- end edit -->

                                                <form action="{{route('partner.destroy', $partner->id)}}" method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button data-tooltip-target="delete-button" class="btn btn-outline-danger" data-toggle="tooltip" data-placement="top">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--/.col (right) -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

@endsection