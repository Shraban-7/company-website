@extends('admin.layouts.app')
@section('title','Add Service Informations')
@section('main')

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5>Add Service Informations</h5>
</div>


<div class="card">
    <div class="card-body">
        <form method="POST" action="{{route('services.informations.store')}}" enctype="multipart/form-data">
            @csrf
            <div class="form-group d-flex row">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Head Section Title</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="head_title" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label>Main Section Title</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="main_title" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Main Section Description</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="main_description" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Industry Section Title</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="industry_title" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="">Industry Section Description</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="industry_description" class="form-control" required>
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>

@endsection