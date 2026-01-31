<div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="card-title">Objectives</h3>
    <button class="btn btn-default btn-sm" data-toggle="modal" data-target="#objCreateModal">
        <i class="fa fa-plus mr-1"></i>Add
    </button>
</div>

@foreach ($product->objectives as $objective)
<div class="card mb-2">
    <div class="card-body py-2">
        <div class="d-flex justify-content-between">
            <div>
                <div class="d-flex align-items-center">
                    <img src="{{ storage_url($objective->icon) }}" alt="icon" height="32" width="32">
                    <div class="mx-2">
                        <span>{{ $objective->text }}</span>
                        <p class="text-muted small mb-0">{{ $objective->description }}</p>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-default border mr-1" data-toggle="modal" data-target="#objEditModal{{$objective->id}}">
                    <i class="fas fa-edit text-primary"></i>
                </button>
                <a href="{{ route('products.objectives.delete', $objective->id) }}" class="btn btn-sm btn-light border" onclick="return confirm('Are you sure?')">
                    <i class="fas fa-trash text-danger"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="objEditModal{{$objective->id}}">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Objective</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('products.objectives.update', $objective->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="text" class="form-control" value="{{ $objective->text }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required>{{ $objective->description }}</textarea>
                    </div>
                    <label>Icon</label>
                    <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input" id="iconInput" name="icon">
                        <label class="custom-file-label" for="iconInput">Choose file</label>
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

@endforeach

<div class="modal fade" id="objCreateModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Objective</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('products.objectives.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required></textarea>
                    </div>
                    <label>Icon</label>
                    <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input" id="iconInput" name="icon" required>
                        <label class="custom-file-label" for="iconInput">Choose file</label>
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