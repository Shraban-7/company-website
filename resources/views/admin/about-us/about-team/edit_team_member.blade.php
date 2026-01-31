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
            <form action="{{ route('create_team_member.update', ['create_team_member' => $create_team_member->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('patch')
                <div class="mb-3 row">
                    <div class="mb-3 row">
                        <label for="inputName" class="col-sm-3 col-form-label">Name</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="inputname" name="name" value="{{ old('name', $create_team_member->name) }}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="inputMemberImage" class="col-sm-3 col-form-label">Member Image</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" id="inputMemberImage" name="member_image" value="{{ $create_team_member->member_image }}">
                            <img src="/storage/team_members/{{ $create_team_member->member_image }}" alt="">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="inputPosition" class="col-sm-3 col-form-label">Position</label>
                        <div class="col-sm-9">

                            <select class="form-select" aria-label="Default select example" id="inputPosition" name="category_name">

                                <option></option>
                                @foreach ($create_teams_categories as $create_teams_category)
                                <option value="{{ $create_teams_category->category_name }}" {{ $create_teams_category->category_name == $create_team_member->category_name ? 'selected' : '' }}>
                                    {{ $create_teams_category->category_name }}
                                </option>
                                @endforeach
                            </select>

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