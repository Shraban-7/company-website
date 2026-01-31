@extends('admin.layouts.app')
@section('main')
<div class="content-wrapper">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Post</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">DataTables</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="row">
            <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex">

                        <h5 class="card-title mb-0 mt-2 me-2">Categories</h5>
                        <div class="pull-right">
                            <a href="{{ route('create_category.create') }}" class="btn btn-info">create</a>
                        </div>
                    </div>
                    <table class="table table-hover my-0">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th class=" d-xl-table-cell">Category Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($createTeams as $key => $createTeam)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td class=" d-xl-table-cell">{{ $createTeam->category_name }}</td>
                                <td>
                                    <a href="{{ route('create_category.edit', ['create_category' => $createTeam->id]) }}" class="btn btn-primary btn-sm">Edit</a> |
                                    <form action="{{ route('create_category.destroy', ['create_category' => $createTeam->id]) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('are you sure want to delete?')">Delete</button>

                                    </form>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex">

                        <h5 class="card-title mb-0 mt-2 me-2">Team Member</h5>
                        <div class="pull-right">
                            <a href="{{ route('create_team_member.create') }}" class="btn btn-info">create</a>
                        </div>
                    </div>
                    <table class="table table-hover my-0">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th class=" d-xl-table-cell">Name</th>
                                <th class=" d-xl-table-cell">Position</th>
                                <th class=" d-xl-table-cell">Image</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($createTeamMembers as $key => $createTeamMember)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td class=" d-xl-table-cell">{{ $createTeamMember->name }}</td>
                                <td class=" d-xl-table-cell">{{ $createTeamMember->category_name }}</td>
                                <td><img src="/storage/team_members/{{ $createTeamMember->member_image }}" style="width: 70px; height: 40px;" alt="member image"></td>
                                <td>
                                    <a href="{{ route('create_team_member.edit', ['create_team_member' => $createTeamMember->id]) }}" class="btn btn-primary btn-sm">Edit</a> |
                                    <form action="{{ route('create_team_member.destroy', ['create_team_member' => $createTeamMember->id]) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('are you sure want to delete?')">Delete</button>

                                    </form>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                <div class="card flex-fill">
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
                            {{-- @foreach ($createTeamDescriptions as $key => $createTeamDescription) --}}
                            @forelse($createTeamDescriptions as $key =>$createTeamDescription)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td class=" d-xl-table-cell">{{ $createTeamDescription->title }}</td>
                                <td class=" d-xl-table-cell">{{ $createTeamDescription->description }}</td>
                                {{-- <td><img src="/storage/team_members/{{$createTeamDescriptions->member_image}}" style="width: 70px; height: 40px;" alt="member image"></td> --}}
                                <td><a href={{ route('createTeamDescription.images', $createTeamDescription->id) }} class="btn btn-outline-dark">View</a></td>
                                <td>
                                    <a href="{{ route('create_team_description.edit', ['create_team_description' => $createTeamDescription->id]) }}" class="btn btn-primary btn-sm">Edit</a> |
                                    <form action="{{ route('create_team_description.destroy', ['create_team_description' => $createTeamDescription->id]) }}" method="post" class="d-inline">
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
                            {{-- @endforeach --}}
                            @endforelse


                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

@endsection