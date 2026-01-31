@extends('admin.layouts.app')
@section('main')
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
                    <h1>Create Post</h1>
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
                    <div class="card-header d-flex">

                        <h5 class="card-title mb-0 mt-2 me-2">Categories</h5>
                        <div class="pull-right">
                            <a href="{{ route('aboutourEvent.create') }}" class="btn btn-info">create</a>
                        </div>
                    </div>
                    <table class="table table-hover my-0">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Title</th>
                                <th class=" d-xl-table-cell">Event Images</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($ourevents as $key => $ourevent)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $ourevent->title }}</td>

                                <td class=" d-xl-table-cell">
                                    @foreach ($oureventsimages as $key => $oureventsimage)
                                    <img class="img-fluid" width="40px" src="/storage/event_images/{{ $oureventsimage->images }}" class="card-img-top">
                                    @endforeach
                                </td>

                                <td>
                                    <a href="{{ route('aboutourEvent.edit', ['aboutourEvent' => $ourevent->id]) }}" class="btn btn-primary btn-sm">Edit</a> |
                                    <form action="{{ route('aboutourEvent.destroy', ['aboutourEvent' => $ourevent->id]) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('are you sure want to delete?')">Delete</button>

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