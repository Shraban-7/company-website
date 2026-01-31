<div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="card-title">Packages</h3>
    <button class="btn btn-default btn-sm" data-toggle="modal" data-target="#packageCreateModal">
        <i class="fa fa-plus mr-1"></i>Add
    </button>
</div>

<div class="row">
    @foreach ($product->packages as $package)
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="text-center">
                    <img class="mb-3" src="{{ storage_url($package->image) }}" alt="image" style="width: 100px; height:100px;">
                </div>
                <div class="d-flex justify-content-between">
                    <span class="h5">{{ $package->title }}</span>
                    <span class="h5">{{ $package->price }}</span>
                </div>
                @foreach ($package->features_list as $list)
                <p class="mb-0">
                    <i class="fa fa-check-circle text-success"></i> {{ $list }}
                </p>
                @endforeach
                @foreach ($package->non_features_list as $list)
                <p class="mb-0">
                    <i class="fa fa-check-circle text-muted"></i> {{ $list }}
                </p>
                @endforeach
            </div>
            <div class="card-footer">
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm btn-default border mr-1" data-toggle="modal" data-target="#packageEditModal{{$package->id}}">
                        <i class="fas fa-edit text-primary"></i>
                    </button>
                    <a href="{{ route('products.packages.delete', $package->id) }}" class="btn btn-sm btn-light border" onclick="return confirm('Are you sure?')">
                        <i class="fas fa-trash text-danger"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="packageEditModal{{$package->id}}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('products.packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" placeholder="eg. Basic" required value="{{ $package->title }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Price</label>
                                <input type="text" name="price" class="form-control" placeholder="eg. 5500 BDT" required value="{{ $package->price }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Features</label>
                            <textarea name="features" class="form-control" placeholder="eg. 3 Projects, Free Maintenance" required>{{ $package->features }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label>Excluded Features</label>
                            <textarea name="non_features" class="form-control" placeholder="eg. subdomains, ssl certificate" required>{{ $package->non_features }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label>Link</label>
                            <input type="text" name="link" class="form-control" required value="{{ $package->link }}">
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

    @endforeach
</div>

<div class="modal fade" id="packageCreateModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Package</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('products.packages.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" placeholder="eg. Basic" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Price</label>
                            <input type="text" name="price" class="form-control" placeholder="eg. 5500 BDT" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Features</label>
                        <textarea name="features" class="form-control" placeholder="eg. 3 Projects, Free Maintenance" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Excluded Features</label>
                        <textarea name="non_features" class="form-control" placeholder="eg. subdomains, ssl certificate" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Link</label>
                        <input type="text" name="link" class="form-control" required>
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