@endsection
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
                <div class="card-header">
                    show Details <a href="{{ route('aboutTeam.index') }}" class="btn btn-info">List</a>
                </div>
                <div style="text-align: center;">
                    <h2>Title: </h2>
                    <p class="text-info ms-4">{{ $aboutTeam->name }}</p>
                    <h2>Description: </h2>
                    <p class="text-info ms-4">{{ $aboutTeam->description }}</p>
                    <h2>Image</h2>
                    <img src="/storage/aboutTeam/{{ $aboutTeam->team_image }}" class="ms-3" width="300px"
                        height="200px" alt="">
                    <h2>Name: </h2>
                    <p class="text-info ms-4">{{ $aboutTeam->name }}</p>
                    <h2>Position: </h2>
                    <p class="text-info ms-4">{{ $aboutTeam->position }}</p>
                </div>






            </div>



        </div>

    </div>

</section>
</div>
@endsection
