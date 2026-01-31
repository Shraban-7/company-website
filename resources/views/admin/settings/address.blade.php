@extends('admin.layouts.app')
@section('title', 'Address')
@section('main')

<div class="d-flex justify-content-between align-items-center mb-2">
    <h4 class="mb-0">Addresses</h4>
    <button type="button" class="btn btn-light border btn-sm" data-toggle="modal" data-target="#addressModal">
        <i class="fa fa-plus"></i> Add New Address
    </button>
</div>

<div class="row">
    @foreach ($addresses as $address)
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.settings.address') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $address->id }}">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" class="form-control" name="title" value="{{ $address->title }}">
                    </div>
                    <div class="mb-3">
                        <label>Street</label>
                        <input type="text" class="form-control" name="street" value="{{ $address->street }}">
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label>District</label>
                            <input type="text" class="form-control" name="district" value="{{ $address->district }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>ZIP</label>
                            <input type="text" class="form-control" name="zip" value="{{ $address->zip }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Latitude</label>
                            <input type="text" class="form-control" name="latitude" value="{{ $address->latitude }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Longitude</label>
                            <input type="text" class="form-control" name="longitude" value="{{ $address->longitude }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>


<div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Address</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.settings.address') }}" method="POST">
                <div class="modal-body">
                    @CSRF
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" class="form-control mb-3" placeholder="eg. Head Office" name="title" autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label>Street</label>
                        <input type="text" class="form-control mb-3" placeholder="eg. H-1, Road-1, Block-A, Banasree" name="street" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>District</label>
                            <input type="text" class="form-control mb-3" placeholder="eg. Dhaka" name="district" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label>ZIP</label>
                            <input type="text" class="form-control mb-3" placeholder="eg. 1219" name="zip" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label>Latitude</label>
                            <input type="text" class="form-control mb-3" placeholder="eg. 0.0.0.0" name="latitude" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label>Longitude</label>
                            <input type="text" class="form-control mb-3" placeholder="eg. 0.0.0.0" name="longitude" autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection