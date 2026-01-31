@extends('admin.layouts.app')
@section('title', 'Blog Categories')
@section('main')

<div class="d-flex justify-content-between mb-2">
    <h4 class="mb-0">Categories</h4>
    <button class="btn btn-sm btn-light border" data-toggle="modal" data-target="#categoryModal">
        <i class="fa fa-plus"></i> Add New
    </button>
</div>
<table class="table table-hover my-0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>
                <div class="d-flex">
                    <button class="btn btn-sm btn-light border text-primary" data-toggle="modal" data-target="#editModal{{$category->id}}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <form action="{{ route('admin.blogs.categories.delete', $category->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light border text-danger mx-1" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        <div class="modal fade" id="editModal{{$category->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Edit Category</h1>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="{{ route('admin.blogs.categories.update', $category->id) }}">
                        @CSRF
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" class="form-control" name="name" value="{{ $category->name }}">
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </tbody>
</table>

<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5">Add Category</h1>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{ route('admin.blogs.categories.store') }}">
                @CSRF
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <button type="submit" class="bt btn-primary mb-2">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection