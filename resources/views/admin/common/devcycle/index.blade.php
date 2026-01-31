@extends('admin.layouts.app')
@section('main')

<div class="row">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Development Cycle</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('dev-cycle.store') }}">
                    @csrf
                    <label>Title</label>
                    <input type="text" name="title" class="form-control mb-3">

                    <label>Description</label>
                    <div id="quill-description" class="form-control mb-3"></div>
                    <input type="hidden" name="description" id="description-input">
                    <button type="Save" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row d-flex justify-content-center">
    @foreach ($steps as $index => $item)
    <div class="card col-sm-3 m-3" style="height:300px">
        <div class="card-header d-flex justify-content-between">
            <h3>{{ $index + 1 }}</h3>{{ $item->title }}
        </div>
        <div class="card-body">
            {!! $item->description !!}
        </div>
        <div class="card-footer row">
            <a class=" col btn btn-primary" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                <i class="fas fa-edit"></i>
            </a>
            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel{{ $item->id }}"> Edit {{ $item->title }}</h5>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('dev-cycle.update', $item->id) }}" enctype="multipart/form-data" method="POST">
                                @csrf
                                @method('PATCH')
                                <label>Title</label>
                                <input type="text" value="{{$item->title}}" name="title" class="form-control mb-2" placeholder="Ex. Frontend/Mobile App/Cloud">

                                <label>Description</label>
                                <div id="quill-update-description-{{$item->id}}" class="form-control mb-3">{!!$item->description!!}</div>
                                <input type="hidden" name="description" value="{{$item->description}}" id="description-update-input-{{$item->id}}">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <form class="col" style="display: inline" action="{{ route('dev-cycle.destroy', $item->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('are you really want to delete this')">Delete</button>
            </form>

        </div>
    </div>

    <script>
        // Function to initialize Quill editor
        function initializeQuill(editorId, inputId) {
            var quill = new Quill(`#${editorId}`, {
                theme: 'snow'
            });

            // quill.format('list', 'bullet');

            quill.on('text-change', function() {
                var content = quill.root.innerHTML;
                document.getElementById(inputId).value = content;
            });
        }
        initializeQuill('quill-update-description-{{$item->id}}', 'description-update-input-{{$item->id}}');
    </script>
    @endforeach
</div>

<script>
    // Function to initialize Quill editor
    function initializeQuill(editorId, inputId) {
        var quill = new Quill(`#${editorId}`, {
            theme: 'snow'
        });

        // quill.format('list', 'bullet');

        quill.on('text-change', function() {
            var content = quill.root.innerHTML;
            document.getElementById(inputId).value = content;
        });
    }

    // Initialize Quill editors
    initializeQuill('quill-description', 'description-input');
</script>

@endsection