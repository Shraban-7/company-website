@extends('admin.layouts.app')
@section('title', 'Clients')
@section('main')

<h4>Clients</h4>

<form method="POST" action="{{ route('about.clients.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <input type="text" name="title" class="form-control" placeholder="Title">
        </div>
        <div class="col-md-5 mb-3">
            <input type="file" name="logo" class="form-control">
        </div>
        <div class="col-md-1 mb-3">
            <button type="submit" class="btn btn-primary w-100">Save</button>
        </div>
    </div>
</form>

<div class="d-flex flex-wrap">
    @foreach ($clients as $client)
    <div class="card me-3 mb-3">
        <div class="card-body text-center">
            <img src="{{ storage_url($client->logo) }}" alt="logo" height="86" width="86">
            <p class="mt-2 mb-0 fw-bold">{{ $client->title }}</p>
            <form action="{{ route('about.clients.delete', $client->id) }}" class="d-none" method="POST" id="deleteForm{{$client->id}}">
                @csrf
                @method('DELETE')
            </form>
            <i class="fa fa-edit text-primary" role="button" data-toggle="modal" data-target="#editModal{{ $client->id }}"></i>
            <i class="fa fa-trash text-danger mx-2 deleteBtn" role="button" data-id="{{$client->id}}"></i>
        </div>
    </div>

    <div class="modal fade" id="editModal{{ $client->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit {{ $client->title }}</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('about.clients.update', $client->id) }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $client->title }}">
                        </div>
                        <img src="{{ storage_url($client->logo) }}" alt="image" class="img-fluid" width="75px">
                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="logo" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@push('scripts')
<script>
    $('.deleteBtn').click(function() {
        var id = $(this).data('id');
        $('#deleteForm' + id).submit();
    });
</script>

@endpush

@endsection