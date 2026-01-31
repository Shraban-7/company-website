@extends('admin.layouts.app')
@section('title', 'Industry')
@section('main')

<h5>Industry</h5>
<form method="POST" action="{{route('services.industry.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <input type="text" name="title" class="form-control" placeholder="Title">
        </div>
        <div class="col-md-5 mb-3">
            <input type="file" name="icon_path" class="form-control">
        </div>
        <div class="col-md-1 mb-3">
            <button type="submit" class="btn btn-primary btn-block">Save</button>
        </div>
    </div>
</form>

<div class="row">
    @foreach ($industries as $industry)
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <img src="{{ storage_url($industry->icon_path) }}" class="rounded-circle me-1" alt="icon" height="32" width="32">
                    <h5 class="mb-0">{{ $industry->title }}</h5>
                </div>
                <div class="d-flex mt-3">
                    <a class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#editModal{{ $industry->id }}">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('services.industry.destroy', $industry->id) }}" method="post">
                        @method('DELETE')
                        @csrf
                        <button data-tooltip-target="delete-button" class="btn btn-outline-danger btn-sm mx-2" data-toggle="tooltip" data-placement="top">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal{{ $industry->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $industry->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel{{ $industry->id }}">
                        Edit {{ $industry->title }}</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('services.industry.update', $industry->id) }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-12 mb-3">
                                <input type="text" name="title" class="form-control" value="{{ $industry->title }}">
                            </div>
                            <div class="col-12 mb-3">
                                <img src="{{ storage_url($industry->icon_path) }}" class="rounded-circle mb-2" alt="icon" height="72" width="72">
                                <input type="file" name="icon_path" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mb-2">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection