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
                    <h1>Edit Job Information</h1>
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
        <div class="container-fluid p-0">
            <form action="{{ route('jobinformation.update', ['jobinformation' => $jobinformation->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('patch')

                <div class="row mb-2">
                    <div class="col">
                        <h5>Edit Job Posting</h5>
                    </div>
                    <div class="col text-end">
                        <a href="{{ route('jobinformation.index') }}" class="btn btn-primary">All Jobs</a>
                    </div>
                </div>

                <div class="form-group mb-2 row">
                    <label for="inputTitle" class="col-sm-2 col-form-label">Job Title</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputTitle" name="title" value="{{ $jobinformation->title }}" required>
                    </div>
                </div>

                <div class="form-group mb-2 row">
                    <label for="inputDescription" class="col-sm-2 col-form-label">Job Description</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputDescription" name="description" value="{{ $jobinformation->description }}" required>
                    </div>
                </div>

                <div class="form-group mb-2 row">
                    <label for="inputShortDescription" class="col-sm-2 col-form-label">Short Description</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputShortDescription" name="short_description" value="{{ $jobinformation->short_description }}" required>
                    </div>
                </div>

                <div class="form-group mb-2 row">
                    <label for="employment_status" class="col-sm-2 col-form-label">Employment Status</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="employment_status" name="employment_status">
                            <option value="">Select Type</option>
                            <option value="FullTime" {{ $jobinformation->employment_status === 'FullTime' ? 'selected' : '' }}>Full Time</option>
                            <option value="HalfTime" {{ $jobinformation->employment_status === 'HalfTime' ? 'selected' : '' }}>Half Time</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-2 row">
                    <label for="work_environment" class="col-sm-2 col-form-label">Work Environment</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="work_environment" name="work_environment">
                            <option value="">Select Type</option>
                            <option value="Remote" {{ $jobinformation->work_environment === 'Remote' ? 'selected' : '' }}>Remote</option>
                            <option value="Onsite" {{ $jobinformation->work_environment === 'Onsite' ? 'selected' : '' }}>Onsite</option>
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

                <button type="submit" class="btn btn-success w-100 mb-2">Update</button>
            </form>
        </div>
    </section>
</div>


<script>
    function initializeQuill(editorId, inputId, initialValue) {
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
            console.log(content);
        });

        // Set initial value from PHP variable
        quill.clipboard.dangerouslyPasteHTML(initialValue);
    }

    // Assuming $jobinformation is an object with properties for each editor content
    var facilities = <?php echo json_encode($jobinformation->facilities); ?>;
    var responsibilities = <?php echo json_encode($jobinformation->responsibilities); ?>;
    var requirements = <?php echo json_encode($jobinformation->requirements); ?>;

    // Initialize Quill editors with the PHP values
    initializeQuill('quill-editor-facility', 'facility-input', facilities);
    initializeQuill('quill-editor-responsibility', 'responsibility-input', responsibilities);
    initializeQuill('quill-editor-requirement', 'requirement-input', requirements);
</script>

@endsection