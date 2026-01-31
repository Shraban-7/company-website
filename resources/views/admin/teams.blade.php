@extends('admin.layouts.app')
@section('title', 'Team')
@section('main')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-end">
                    <h5 class="mb-0">Members</h5>
                    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createMemberModal">Add Member</button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover my-0">
                    <thead>
                        <tr>
                            <th class="d-xl-table-cell">Image</th>
                            <th class="d-xl-table-cell">Name</th>
                            <th class="d-xl-table-cell">Designation</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($members as $member)
                        <tr>
                            <td class=" d-xl-table-cell">
                                <img src="{{ storage_url($member->member_image) }}" alt="image" height="48" width="48" class="rounded-circle">
                            </td>
                            <td>
                                {{ $member->name }}
                            </td>
                            <td>
                                {{ $member->category_name }}
                            </td>
                            <td>
                                <a class="btn btn-primary btn-sm" data-target="#editMemberModal{{$member->id}}" data-toggle="modal">
                                    <i class="far fa-edit"></i>
                                </a>
                                <form action="{{ route('teams.delete', $member->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('are you sure want to delete?')">
                                        <i class="far fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editMemberModal{{$member->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Add {{ $member->name }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('teams.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <label>Designation</label>
                                                <select name="category" class="form-select">
                                                    @foreach ($categories as $category)
                                                    <option value="{{ $category->category_name }}" {{ $member->category_name == $category->category_name ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Name</label>
                                                <input type="text" class="form-control" name="name" value="{{ $member->name }}">
                                            </div>
                                            <div class="mb-3">
                                                <img src="{{ storage_url($member->member_image) }}" alt="image" height="100" width="100" class="mb-2">
                                                <input type="file" class="form-control" name="image">
                                            </div>
                                            <button type="submit" class="btn btn-primary mb-2">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Category</h5>
                    <form action="{{ route('teams.category.store') }}" method="POST">
                        @CSRF
                        <div class="input-group">
                            <input type="text" name="category_name" class="form-control" placeholder="Category name" required>
                            <button class="btn btn-primary" type="submit">Save</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover my-0">
                    <thead>
                        <tr>
                            <th class="d-xl-table-cell">Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                        <tr>
                            <td class=" d-xl-table-cell">{{ $category->category_name }}</td>
                            <td>
                                <a data-toggle="modal" data-target="#categoryEditModal{{$category->id}}" class="btn btn-primary btn-sm">
                                    <i class="far fa-edit"></i>
                                </a>
                                <form action="{{ route('teams.category.delete', $category->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('are you sure want to delete?')">
                                        <i class="far fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="categoryEditModal{{$category->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Edit {{ $category->category_name }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('teams.category.update', $category->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-3">
                                                <label>Name</label>
                                                <input type="text" class="form-control" name="name" value="{{ $category->category_name }}">
                                            </div>
                                            <button type="submit" class="btn btn-primary mb-2">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="createMemberModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Member</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Designation</label>
                        <select name="category" class="form-select">
                            @foreach ($categories as $category)
                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name">
                    </div>
                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" class="form-control" name="image">
                    </div>
                    <button type="submit" class="btn btn-primary mb-2">Save Member</button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="card flex-fill d-none">
    <div class="card-header d-flex">

        <h5 class="card-title mb-0 mt-2 me-2">SpinnerTech Description</h5>
        <div class="pull-right">
            <a href="{{ route('create_team_description.create') }}" class="btn btn-info">create</a>
        </div>
    </div>
    <table class="table table-hover my-0">
        <thead>
            <tr>
                <th>SL</th>
                <th class=" d-xl-table-cell">Title</th>
                <th class=" d-xl-table-cell">Description</th>
                <th class=" d-xl-table-cell">Images</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($descriptions as $key => $description)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td class=" d-xl-table-cell">{{ $description->title }}</td>
                <td class=" d-xl-table-cell">{{ $description->description }}</td>
                {{-- <td><img src="/storage/team_members/{{$descriptions->member_image}}" style="width: 70px; height: 40px;" alt="member image"></td> --}}
                <td><a href={{ route('description.images', $description->id) }} class="btn btn-outline-dark">View</a></td>
                <td>
                    <a href="{{ route('create_team_description.edit', ['create_team_description' => $description->id]) }}" class="btn btn-primary btn-sm">Edit</a> |
                    <form action="{{ route('create_team_description.destroy', ['create_team_description' => $description->id]) }}" method="post" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('are you sure want to delete?')">Delete</button>

                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Not description yet!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection