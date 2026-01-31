<div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="card-title">Features</h3>
    <button class="btn btn-default btn-sm" data-toggle="modal" data-target="#featureCreateModal">
        <i class="fa fa-plus mr-1"></i>Add
    </button>
</div>

@foreach ($product->features as $feature)
<div class="card mb-2">
    <div class="card-body py-2">
        <div class="d-flex justify-content-between">
            <div>
                <div class="d-flex align-items-center">
                    <img src="{{ storage_url($feature->image) }}" alt="icon" height="32" width="32">
                    <div class="mx-2">
                        <span>{{ $feature->title }}</span>
                        <p class="text-muted small mb-0">{{ $feature->description }}</p>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-default border mr-1" data-toggle="modal" data-target="#featureEditModal{{$feature->id}}">
                    <i class="fas fa-edit text-primary"></i>
                </button>
                <a href="{{ route('products.features.delete', $feature->id) }}" class="btn btn-sm btn-light border" onclick="return confirm('Are you sure?')">
                    <i class="fas fa-trash text-danger"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="featureEditModal{{$feature->id}}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Feature</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('products.features.update', $feature->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $feature->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Link</label>
                        <input type="text" name="link" class="form-control" value="{{ $feature->link }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required>{{ $feature->description }}</textarea>
                    </div>
                    <label>Image</label>
                    <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input" name="image">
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

<div class="modal fade" id="featureCreateModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Feature</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('products.features.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Link</label>
                        <input type="text" name="link" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required></textarea>
                    </div>
                    <label>Image</label>
                    <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input" name="image" required>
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