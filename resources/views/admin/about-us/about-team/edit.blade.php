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
        <div class="container-fluid p-0">
            <h1 class="h3 mb-3">Brand</h1>
            <div class="card-header">
                Edit Brand <a href="{{route('brands.index')}}" class="btn btn-info">List</a>
            </div>
            <div class="card-body">
                <form action="{{route('brands.update',['brand'=>$brand->id])}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('patch')
                    <div class="mb-3 row">
                        <div class="mb-3">
                            <label for="inputTitle" class="col-sm-3 col-form-label">Brand</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="inputTitle" name="brand_name" value="{{old('brand_name',$brand->brand_name)}}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="inputTitle" class="col-sm-3 col-form-label">picture</label>
                            <div class="col-sm-9">
                                <input type="file" class="form-control" id="inputTitle" name="brand_image" value="{{old('brand_image',$brand->brand_image)}}">
                            </div>
                        </div>


                    </div>

                    <div class="mb-3 row">
                        <div class="col-sm-9 offset-3">
                            <button type="submit" class="btn btn-info">submit</button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </section>
</div>

@endsection