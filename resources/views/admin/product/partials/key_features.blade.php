<div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="card-title">Key Features</h3>
    <button class="btn btn-default btn-sm" data-toggle="modal" data-target="#kfCreateModal">
        <i class="fa fa-plus mr-1"></i>Add
    </button>
</div>

@foreach ($product->key_features as $keyFeature)
<div class="card mb-2">
    <div class="card-body py-2">
        <div class="d-flex justify-content-between">
            <div>
                <div class="d-flex align-items-center">
                    <img src="{{ storage_url($keyFeature->icon) }}" alt="icon" height="32" width="32">
                    <div class="mx-2">
                        <span>{{ $keyFeature->text }}</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-default border mr-1" data-toggle="modal" data-target="#kfEditModal{{$keyFeature->id}}">
                    <i class="fas fa-edit text-primary"></i>
                </button>
                <a href="{{ route('products.keyFeatures.delete', $keyFeature->id) }}" class="btn btn-sm btn-light border" onclick="return confirm('Are you sure?')">
                    <i class="fas fa-trash text-danger"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="kfEditModal{{$keyFeature->id}}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Key Feature</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('products.keyFeatures.update', $keyFeature->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="text" class="form-control" value="{{ $keyFeature->text }}" required>
                    </div>
                    <label>Icon</label>
                    <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input" name="icon">
                        <label class="custom-file-label">Choose file</label>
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

<div class="modal fade" id="kfCreateModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Key Feature</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('products.keyFeatures.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="text" class="form-control" required>
                    </div>
                    <label>Icon</label>
                    <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input" name="icon" required>
                        <label class="custom-file-label">Choose file</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>