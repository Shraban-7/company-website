@extends('admin.layouts.app')
@section('title', 'FAQ')
@section('main')

<div class="d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Topics</h5>
    <button type="button" class="btn btn-light btn-sm border" data-toggle="modal" data-target="#topicCreateModal">
        <i class="fa fa-plus"></i> Add Topic
    </button>
</div>

<div class="d-flex flex-wrap mt-2">
    @foreach ($topics as $topic)
    <div class="d-flex align-items-center bg-white p-2 mr-1 mb-1 border rounded-sm">
        <span>{{ $topic->title }}</span>
        <button class="btn btn-primary btn-sm mx-1" data-toggle="modal" data-target="#topicEditModal{{ $topic->id }}"><i class="far fa-edit"></i></button>
        <form action="{{ route('admin.settings.faq.topic') }}" method="post">
            @method('DELETE')
            @csrf
            <input type="hidden" name="id" value="{{ $topic->id }}">
            <button class="btn btn-danger btn-sm">
                <i class="fas fa-trash-alt"></i>
            </button>
        </form>
    </div>
    <div class="modal fade" id="topicEditModal{{$topic->id}}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Topic</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.settings.faq.topic') }}">
                    @method('PUT')
                    <div class="modal-body">
                        @csrf
                        <label>Topic Name</label>
                        <input type="hidden" name="id" value="{{ $topic->id }}">
                        <input type="text" class="form-control mb-3" placeholder="Topic name" name="title" value="{{ $topic->title }}">
                        <button type="submit" class="btn btn-primary mb-2">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="modal fade" id="topicCreateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Topic</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.settings.faq.topic') }}">
                <div class="modal-body">
                    @csrf
                    <label>Topic Name</label>
                    <input type="text" class="form-control mb-3" placeholder="Topic name" name="title">
                    <button type="submit" class="btn btn-primary mb-2">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<h5 class="mt-3"></h5>
<div class="d-flex justify-content-between align-items-end">
    <h5 class="mb-0">FAQ's</h5>
    <button type="button" class="btn btn-light border btn-sm" data-toggle="modal" data-target="#faqCreateModal">
        <i class="fa fa-plus"></i> Add FAQ
    </button>
</div>

<div class="accordion mt-2" id="faqAccordion">
    @foreach ($faqs as $faq)
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading{{$faq->id}}">
            <button class="accordion-button collapsed" type="button" data-toggle="collapse" data-target="#collapse{{$faq->id}}" aria-expanded="true" aria-controls="collapse{{$faq->id}}">
                {{ $faq->question }}
            </button>
        </h2>
        <div id="collapse{{$faq->id}}" class="accordion-collapse collapse" aria-labelledby="heading{{$faq->id}}" data-parent="#faqAccordion">
            <div class="accordion-body">
                {{ $faq->answer }}
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="modal fade" id="faqCreateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add FAQ</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.settings.faq.store') }}">
                <div class="modal-body">
                    @csrf
                    <div class="mb-3">
                        <label>Topic</label>
                        <select name="topic_id" class="custom-select">
                            @foreach ($topics as $topic)
                            <option value="{{ $topic->id }}">{{ $topic->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Question</label>
                        <input type="text" class="form-control" placeholder="Question" name="question">
                    </div>
                    <div class="mb-3">
                        <label>Answer</label>
                        <input type="text" class="form-control" placeholder="Answer" name="answer">
                    </div>
                    <button type="submit" class="btn btn-primary mb-2">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection