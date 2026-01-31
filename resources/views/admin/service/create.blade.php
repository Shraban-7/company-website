@extends('admin.layouts.app')
@section('title','Add Service')
@section('main')

<h4>Add Service</h4>
<div>
    <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" class="form-control" name="title">
        </div>
        <div class="mb-3">
            <label>Short Description</label>
            <textarea type="text" name="short_description" class="form-control" placeholder="Short description"></textarea>
            <small class="form-text text-muted">Max: 255 characters</small>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea type="text" name="description" class="summernote" placeholder="Description"></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Banner</label>
                <input type="file" name="banner" class="form-control" id="exampleInputEmail1" value="">
            </div>
            <div class="col-md-6 mb-3">
                <label>Icon</label>
                <input type="file" name="icon" class="form-control " id="exampleInputEmail1" value="">
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="mb-0">Subservice</label>
                    <p class="mb-0">Not in list? <a href="">Add</a></p>
                </div>
                <select name="subServices[]" class="select2 w-100" multiple="multiple">
                    @foreach ($subServices as $subService)
                    <option value="{{ $subService->id }}">{{ $subService->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="mb-0">Budgets</label>
                    <p class="mb-0">Not in list? <a href="">Add</a></p>
                </div>
                <select name="budgets[]" class="select2 w-100" multiple="multiple">
                    @foreach ($budgets as $budget)
                    <option value="{{ $budget->id }}">{{ $budget->title }} ({{ $budget->range_from }} - {{ $budget->range_to }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label class="mb-0">Technologies</label>
                    <p class="mb-0">Not in list? <a href="">Add</a></p>
                </div>
                <select name="technologies[]" class="select2 w-100" multiple="multiple">
                    @foreach ($technologies as $tech)
                    <option value="{{ $tech->id }}">{{ $tech->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label>Select FAQ</label>
            <select name="faq_id" class="form-select">
                @foreach ($faqs as $topic)
                <option value="{{ $topic->id }}">{{ $topic->title }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Save Service</button>
    </form>
</div>

@endsection