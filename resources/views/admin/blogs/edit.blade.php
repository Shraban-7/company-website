@extends('admin.layouts.app')
@section('title', 'Edit Blog')
@section('main')

<h5>Edit Blog</h5>

<?php
$tagIds = $blog->tags->pluck('id')->toArray();
?>

<div class="row">
    <div class="col-md-10 col-xl-7">
        <div class="card">
            <div class="card-body">
                <form id="blog-form" action="{{ route('admin.blogs.update', $blog->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" class="form-control" name="title" value="{{ $blog->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Short Description</label>
                        <input type="text" class="form-control" name="short_description" value="{{ $blog->short_description }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <div id="quill-editor"></div>
                        <input type="hidden" name="body" id="editor-input" value="{{ $blog->body }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-select">
                                <option selected disabled>--Select Category---</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $blog->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Author</label>
                            <select name="user_id" class="form-select">
                                @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $blog->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Tags</label>
                        <select name="tags[]" class="select2 w-100" multiple="multiple" data-tags="true">
                            @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}" {{ in_array($tag->id, $tagIds) ? 'selected' : '' }}>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Banner Image</label>
                        <input type="file" class="form-control" name="banner">
                    </div>

                    <div class="mb-3 px-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" name="show_top" id="show_top_check" {{ $blog->show_top == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_top_check">Show at Top</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Go Back</a>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')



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
        document.getElementById('editor-input').value = content;
    });

    $(document).ready(function() {
        quill.root.innerHTML = document.getElementById('editor-input').value;
    });
</script>

@endpush

@endsection