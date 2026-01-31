@extends('admin.layouts.app')
@section('title', 'Write Blog')
@section('main')

<h5>Write Blog</h5>

<div class="row">
    <div class="col-md-10 col-xl-7">
        <div class="card">
            <div class="card-body">
                <form id="blog-form" action="{{ route('admin.blogs.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" class="form-control" placeholder="Title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label>Short Description</label>
                        <input type="text" class="form-control" placeholder="Short Description" name="short_description" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <div id="quill-editor"></div>
                        <input type="hidden" name="body" id="content-input">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-select">
                                <option selected disabled>--Select Category---</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Author</label>
                            <select name="user_id" class="form-select">
                                @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $user->id == auth()->id() ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Tags</label>
                        <select name="tags[]" class="select2 w-100" multiple="multiple" data-tags="true">
                            @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Banner Image</label>
                        <input type="file" class="form-control" name="banner">
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" name="show_top" id="show_top_check">
                        <label class="form-check-label" for="show_top_check">Show at Top</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Publish</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    var toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'], // toggled buttons
        ['blockquote', 'code-block'],
        ['image'],

        [{
            'header': 1
        }, {
            'header': 2
        }], // custom button values
        [{
            'list': 'ordered'
        }, {
            'list': 'bullet'
        }],
        [{
            'script': 'sub'
        }, {
            'script': 'super'
        }], // superscript/subscript
        [{
            'indent': '-1'
        }, {
            'indent': '+1'
        }], // outdent/indent
        [{
            'direction': 'rtl'
        }], // text direction

        [{
            'header': [1, 2, 3, 4, 5, 6, false]
        }],
        ['link', 'image', 'video', 'formula'], // add's image support
        [{
            'color': []
        }, {
            'background': []
        }], // dropdown with defaults from theme
        [{
            'font': []
        }],
        [{
            'align': []
        }],
        [{
            'image': 'resize'
        }],

        ['clean'] // remove formatting button
    ];

    var quill = new Quill('#quill-editor', {
        modules: {
            toolbar: toolbarOptions,
            imageResize: {
                displaySize: true // This will show the resizing handles on images
            }
        },
        theme: 'snow'
    });

    quill.on('text-change', function() {
        var content = quill.root.innerHTML;
        document.getElementById('content-input').value = content;
    });
</script>
@endsection