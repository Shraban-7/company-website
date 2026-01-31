@extends('admin.layouts.app')
@section('title','Products')
@section('main')

<div class="d-flex justify-content-between mb-2">
    <h4 class="mb-0">Products</h4>
    <a class="btn btn-light border btn-sm" href="{{ route('products.create') }}"><i class="fa fa-plus mr-1"></i>Add Product</a>
</div>

<div class="row">
    @foreach ($products as $product)
    <div class="col-md-3">
        <div class="card">
            <img src="{{ storage_url($product->banner) }}" alt="img" class="card-img-top">
            <div class="card-body">
                <h5 class="mb-0">
                    <a href="{{ $product->link }}" target="_blank">{{ $product->title }}</a>
                </h5>
                <p class="text-muted small mb-0">{{ $product->short_description }}</p>
                <p class="small text-muted mb-0 d-none">{{ $product->short_description }}</p>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-light border mr-1">
                        <i class="fas fa-edit text-primary"></i>
                    </a>
                    <form action="{{ route('products.delete', $product->id) }}">
                        @csrf
                        <button data-tooltip-target="delete-button" class="btn btn-sm btn-light border" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash text-danger"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection