@extends('admin.layouts.app')
@section('title','Product Categories')
@section('main')

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Product Categories</h5>
    <div>
        <form action="{{ route('products.categories.store') }}" method="POST">
            @CSRF
            <div class="input-group">
                <input type="text" class="form-control" name="name" placeholder="Category name" autocomplete="off" required>
                <div class="input-group-append">
                    <button class="btn btn-default" type="submit">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @foreach ($categories as $category)
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <span>{{ $category->name }}</span>
                        @if($category->products_count > 0)
                        <span class="badge bg-primary">{{ $category->products_count }}</span>
                        @endif
                    </div>
                    <div class="d-flex">
                        <button class="btn btn-sm btn-default border mr-1" data-toggle="modal" data-target="#editModal{{$category->id}}">
                            <i class="fas fa-edit text-primary"></i>
                        </button>
                        <a href="{{ route('products.categories.delete', $category->id) }}" class="btn btn-sm btn-light border" onclick="return confirm('This Category Will Be Deleted')">
                            <i class="fas fa-trash text-danger"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal{{$category->id}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">Update Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('products.categories.update', $category->id) }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $category->name }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection