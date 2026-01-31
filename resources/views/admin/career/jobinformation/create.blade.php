@extends('admin.layouts.app')
@section('main')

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

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create New Job</h1>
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
        <!-- <div class="container"> -->
        <div class="row mb-2">
            <div class="col">
                <h5>Create a New Job Posting</h5>
            </div>
            <div class="col text-end">
                <a href="{{route('jobinformation.index')}}" class="btn btn-primary">All Jobs</a>
            </div>
        </div>

        <form method="post" action="{{route('jobinformation.store')}}" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-2 row">
                <label for="inputTitle" class="col-sm-2 col-form-label">
                    Job Title
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputTitle" name="title" required>
                </div>
            </div>
            <div class="form-group mb-2 row">
                <label for="inputDescription" class="col-sm-2 col-form-label">
                    Job Description
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputDescription" name="description" required>
                </div>
            </div>
            <div class="form-group mb-2 row">
                <label for="inputShortDescription" class="col-sm-2 col-form-label">
                    Job Short Description
                </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputShortDescription" name="short_description" required>
                </div>
            </div>

            <div class="form-group mb-2 row">
                <label for="employment_status" class="col-sm-2 col-form-label">Employment Status</label>
                <div class="col-sm-10">
                    <select class="form-control" id="employment_status" name="employment_status">
                        <option>Select Type</option>
                        <option value="FullTime">Full Time</option>
                        <option value="HalfTime">Half Time</option>
                    </select>
                </div>
            </div>

            <div class="form-group mb-2 row">
                <label for="work_environment" class="col-sm-2 col-form-label">Work Environment</label>
                <div class="col-sm-10">
                    <select class="form-control" id="work_environment" name="work_environment">
                        <option>Select Type</option>
                        <option value="Remote">Remote</option>
                        <option value="Onsite">Onsite</option>
                    </select>
                </div>
            </div>

            <div class="row mb-2">
                <label for="facility" class="col-sm-2 col-form-label">Facilities</label>
                <div class="col-sm-9">
                    <div id="quill-editor-facility"></div>
                    <input type="hidden" name="facilities" id="facility-input">
                </div>
            </div>

            <div class="row mb-2">
                <label for="facility" class="col-sm-2 col-form-label">Responsibilities</label>
                <div class="col-sm-9">
                    <div id="quill-editor-responsibility"></div>
                    <input type="hidden" name="responsibilities" id="responsibility-input">
                </div>
            </div>

            <div class="row mb-2">
                <label for="facility" class="col-sm-2 col-form-label">Requirements</label>
                <div class="col-sm-9">
                    <div id="quill-editor-requirement"></div>
                    <input type="hidden" name="requirements" id="requirement-input">
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
        </form>
        <!-- </div> -->
    </section>
</div>



<script>
    // Function to initialize Quill editor
    function initializeQuill(editorId, inputId) {
        var quill = new Quill(`#${editorId}`, {
            modules: {
                toolbar: [
                    [{
                        list: "bullet"
                    }]
                ]
            },
            formats: ['list'],
            placeholder: 'Class Title: use Heading1, Normal/bullet list: Class Topics',
            theme: 'snow'
        });

        quill.format('list', 'bullet');

        quill.on('text-change', function() {
            var content = quill.root.innerHTML;
            document.getElementById(inputId).value = content;
        });
    }

    // Initialize Quill editors
    initializeQuill('quill-editor-facility', 'facility-input');
    initializeQuill('quill-editor-responsibility', 'responsibility-input');
    initializeQuill('quill-editor-requirement', 'requirement-input');
</script>


@endsection