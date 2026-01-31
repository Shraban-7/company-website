@extends('admin.layouts.app')
@section('title','Add Product')
@section('main')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Add Product</h3>
    </div>
    <div class="card-body bg-light">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Product Name" value="{{ old('title') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Link</label>
                    <input type="text" name="link" class="form-control" placeholder="Demo Link" value="{{ old('link') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : ''  }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label>Short Description</label>
                <input type="text" name="short_description" class="form-control" value="{{ old('short_description') }}" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea type="text" name="description" class="form-control" required>{{ old('description') }}</textarea>
            </div>
            <label>Banner Image</label>
            <div class="custom-file mb-3">
                <input type="file" class="custom-file-input" id="bannerInput" name="banner" required>
                <label class="custom-file-label" for="bannerInput">Choose file</label>
            </div>
            <button type="submit" class="btn btn-primary">Save Product</button>
        </form>
    </div>

</div>

@endsection