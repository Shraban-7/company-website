@extends('admin.layouts.app')
@section('title', 'Sub Service')
@section('main')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Sub Service</h3>
            </div>
            <form method="POST" action="{{ route('services.sub-services.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Title">
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image_path" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">#SL</th>
                        <th class="text-center">Title</th>
                        <th class="text-center">Description</th>
                        <th class="text-center">Images</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subServices as $subService)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $subService->title }}</td>
                        <td>{{ $subService->description }}</td>
                        <td style="max-width: 150px;">
                            <img src="{{ storage_url($subService->image_path) }}" alt="Image" width="75px">
                        </td>
                        <td>
                            <div class="d-flex justify-content-evenly">
                                <a class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#editModal{{ $subService->id }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <div class="modal fade" id="editModal{{ $subService->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $subService->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editModalLabel{{ $subService->id }}">
                                                    Edit {{ $subService->title }}</h5>
                                                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('services.sub-services.update', $subService->id) }}" enctype="multipart/form-data" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="mb-3">
                                                        <label>Title</label>
                                                        <input type="text" name="title" class="form-control" value="{{ $subService->title }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Description</label>
                                                        <textarea name="description" class="form-control">{{ $subService->description }}</textarea>
                                                    </div>
                                                    <img src="{{ storage_url($subService->image_path) }}" alt="Image" class="img-fluid" width="75px">
                                                    <div class="mb-3">
                                                        <label>Image</label>
                                                        <input type="file" name="image_path" class="form-control">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <form action="{{ route('services.sub-services.delete', $subService->id) }}" method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button data-tooltip-target="delete-button" class="btn btn-outline-danger btn-sm" data-toggle="tooltip" data-placement="top">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection