@extends('admin.layouts.app')
@section('title', 'Budget')
@section('main')

<h5>Budget</h5>
<form method="POST" action="{{ route('services.budget.store') }}">
    @csrf
    <div class="row">
        <div class="col-md-5 mb-3">
            <input type="text" name="title" class="form-control" placeholder="Title" required>
        </div>
        <div class="col-md-3 mb-3">
            <input type="text" name="range_from" class="form-control" placeholder="Range From" required>
        </div>
        <div class="col-md-3 mb-3">
            <input type="text" name="range_to" class="form-control" placeholder="Range To" required>
        </div>
        <div class="col-md-1 mb-3">
            <button type="submit" class="btn btn-primary btn-block">Save</button>
        </div>
    </div>
</form>

<div class="row">
    @foreach ($budgets as $budget)
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>{{ $budget->title }}</h5>
                <div class="fw-bold fs-2">
                    <span>{{ $budget->range_from }}</span> -
                    <span>{{ $budget->range_to }}</span>
                </div>
                <div class="d-flex mt-2">
                    <a class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#editModal{{ $budget->id }}">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('services.budget.destroy', $budget->id) }}" method="post">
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

    <div class="modal fade" id="editModal{{ $budget->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $budget->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel{{ $budget->id }}">
                        Edit {{ $budget->title }}</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('services.budget.update', $budget->id) }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-12 mb-3">
                                <input type="text" name="title" class="form-control" value="{{ $budget->title }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" name="range_from" class="form-control" placeholder="Range From" value="{{ $budget->range_from }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" name="range_to" class="form-control" placeholder="Range To" value="{{ $budget->range_to }}">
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