@extends('admin.layouts.app')
@section('title', 'Blogs')
@section('main')

<div class="d-flex justify-content-between align-items-end border-bottom mb-3 pb-2">
    <h4 class="mb-0">Blogs</h4>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> New Blog</a>
</div>

<div class="row">
    @foreach ($blogs as $blog)
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <img src="{{ $blog->thumbnail }}" class="card-img-top" alt="thumbnail">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <p class="small text-muted mb-0">Posted: {{ $blog->created_at->format('d M Y') }}</p>
                    <p class="small text-muted mb-0">Upadated: {{ $blog->updated_at->diffForHumans() }}</p>
                </div>
                <h5><a href="{{ route('admin.blogs.show', $blog->id) }}">{{ $blog->title }}</a></h5>

                @foreach ($blog->tags as $tag)
                <button class="btn btn-light border btn-sm me-1 mb-1">#{{ $tag->name }}</button>
                @endforeach

                <p class="card-text">{{ $blog->short_description }}</p>
                <div class="d-flex">
                    <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-light btn-sm border" title="edit">
                        <i class="fa fa-pen text-primary"></i>
                    </a>
                    <a href="{{ route('admin.blogs.visibility', $blog->id) }}" class="btn btn-light btn-sm border mx-1" title="{{ $blog->is_active == 1 ? 'hide' : 'show' }}">
                        <i class="fa {{ $blog->is_active == 0 ? 'fa-eye text-success' : 'fa-eye-slash text-danger' }}"></i>
                    </a>
                    <form action="{{ route('admin.blogs.delete', $blog->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-light btn-sm border" onclick="return confirm('Are you sure?')" title="delete">
                            <i class="fa fa-trash text-danger"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- {{ $blogs->links() }} -->
@endsection