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
            <form action="{{ route('create_category.update', ['create_category' => $create_category->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('patch')
                <div class="mb-3 row">
                    <div class="mb-3 row">
                        <label for="inputcategory" class="col-sm-3 col-form-label">categories</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="inputcategory" name="category_name" value="{{ old('category_name', $create_category->category_name) }}">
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
    </section>
</div>

@endsection