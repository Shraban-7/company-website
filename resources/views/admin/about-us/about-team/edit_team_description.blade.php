@php
$create_teams_categories = App\Models\About\create_team_category::orderBy('id', 'ASC')->get();
@endphp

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
            <form action="{{ route('create_team_description.update', ['create_team_description' => $create_team_description->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('patch')
                <div class="mb-3 row">
                    <div class="mb-3 row">
                        <label for="inputTitle" class="col-sm-3 col-form-label">Title</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="inputTitle" name="title" value="{{ old('title', $create_team_description->title) }}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="description" class="col-sm-3 col-form-label">Description</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="inputTitle" name="description" value="{{ $create_team_description->description }}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="inputImage" class="col-sm-3 col-form-label">Images</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" id="inputImage" name="images[]" value="{{ $create_team_description->images }}" multiple>
                            <img src="/storage/bulk_images/{{ $create_team_description->images }}" alt="">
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