@extends('admin.layouts.app')
@section('title','Edit Service Information')
@section('main')

<div class="card">
    <div class="card-header">
        <h4>Edit Service Information</h4>
    </div>

    <div class="card-body">
        <form method="POST" action="{{route('services.informations.update',$serviceInformation->id)}}">
            @csrf
            <div class="form-group d-flex row">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Head Section Title</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="head_title" class="form-control" value="{{$serviceInformation->head_title}}">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label>Main Section Title</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="main_title" class="form-control" value="{{$serviceInformation->main_title}}">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Main Section Description</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="main_description" class="form-control" value="{{$serviceInformation->main_description}}">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Industry Section Title</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="industry_title" class="form-control" value="{{$serviceInformation->industry_title}}">
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Industry Section Description</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="industry_description" class="form-control" value="{{$serviceInformation->industry_description}}">
                    </div>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>


</div>

@endsection