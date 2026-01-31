@extends('admin.layouts.app')
@section('main')

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Technologies</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('technology.store') }}" enctype="multipart/form-data">
                    @csrf
                    <label for="exampleInputEmail1">Technologies</label>
                    <input type="text" name="title" class="form-control mb-3" placeholder="Ex. Frontend/Mobile App/Cloud">
                    <input type="file" id="images" class="form-control mb-3" name="images[]" multiple accept="image/*">
                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Technology Table</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px">#Sl</th>
                                <th class="text-center">Title</th>
                                <th class="text-center">Images</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($technologies as $technology)
                            <tr>
                                <td>{{ $technology->id }}</td>
                                <td class="text-center">{{ $technology->title }}</td>
                                <td class="text-center" style="max-width: 150px;">
                                    @foreach ($technology->images as $image)
                                    <img src="{{ asset('storage' . $image->image_path) }}" alt="Image" width="50px">
                                    @endforeach
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <a class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#editModal{{ $technology->id }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <div class="modal fade" id="editModal{{ $technology->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editModalLabel{{ $technology->id }}">Edit {{ $technology->title }}</h5>
                                                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="{{ route('technology.update', $technology->id) }}" enctype="multipart/form-data" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <label>Technology with Multiple Image</label>
                                                            <input type="text" name="title" class="form-control" placeholder="Ex. Frontend/Mobile App/Cloud" value="{{ $technology->title }}">
                                                            <div class="d-flex my-3">
                                                                @foreach ($technology->images as $image)
                                                                <div class="">
                                                                    <img src="{{ asset('storage' . $image->image_path) }}" alt="Image" class="img-fluid" width="50px">
                                                                    <i class="fa fa-trash text-danger delete-icon" data-image-id="{{ $image->id }}"></i>
                                                                </div>
                                                                @endforeach
                                                            </div>
                                                            <input type="file" id="images" name="images[]" class="form-control mb-3" multiple accept="image/*">
                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <form action="{{ route('technology.destroy', $technology->id) }}" method="post">
                                            @method('DELETE')
                                            @csrf
                                            <button data-tooltip-target="delete-button" class="btn btn-sm btn-outline-danger mx-2" data-toggle="tooltip" data-placement="top">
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
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.image-wrapper').hover(
            function() {
                $(this).find('.delete-icon').fadeIn();
            },
            function() {
                $(this).find('.delete-icon').fadeOut();
            }
        );
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteIcons = document.querySelectorAll('.delete-icon');

        deleteIcons.forEach(icon => {
            icon.addEventListener('click', function(event) {
                event.preventDefault();

                const imageId = this.getAttribute('data-image-id');
                // console.log(imageId);

                if (confirm('Are you sure you want to delete this image?')) {
                    fetch(`/dashboard/common/technology-image/${imageId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                _method: 'DELETE' // Spoofing the DELETE method
                            })
                        })
                        .then(response => {
                            if (response.ok) {
                                console.log('Image deleted successfully');
                                // Handle success (e.g., remove the image from the DOM)
                                this.parentElement
                                    .remove(); // Remove the image wrapper from the DOM
                            } else {
                                throw new Error('Image deletion failed');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            // Handle the error (e.g., show an error message)
                        });
                }
            });
        });
    });
</script>

@endsection