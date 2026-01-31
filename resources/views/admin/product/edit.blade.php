@extends('admin.layouts.app')
@section('title','Edit Product')
@section('main')

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Update Product</h3>
            </div>
            <div class="card-body bg-light">
                <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Product Name" value="{{ $product->title }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Link</label>
                            <input type="text" name="link" class="form-control" placeholder="Demo Link" value="{{ $product->link }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : ''  }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Short Description</label>
                        <input type="text" name="short_description" class="form-control" value="{{ $product->short_description }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea type="text" name="description" class="form-control" required>{{ $product->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <img src="{{ storage_url($product->banner) }}" alt="banner" class="img-thumbnail" height="200" width="200">
                    </div>
                    <label>Banner Image</label>
                    <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input" id="bannerInput" name="banner">
                        <label class="custom-file-label" for="bannerInput">Choose file</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        @include('admin.product.partials.objectives', ['product' => $product])
        <hr class="mb-2">
        @include('admin.product.partials.modules', ['product' => $product])
        <hr class="mb-2">
        @include('admin.product.partials.key_features', ['product' => $product])
        <hr class="mb-2">
        @include('admin.product.partials.features', ['product' => $product])
    </div>
</div>


@include('admin.product.partials.packages', ['product' => $product])

<hr>

@include('admin.product.partials.information', ['product' => $product])

@endsection