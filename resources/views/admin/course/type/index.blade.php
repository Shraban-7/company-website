@extends('admin.layouts.app')
@section('main')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Course Type</h1>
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

                        <div class="row">
                            <div class="col">
                                <h5 class="card-title mb-0">Types</h5>
                            </div>
                            <div class="col">
                                <h5 class="d-flex justify-content-center">Total {{count($courseTypes)}} Types</h5>
                            </div>
                        </div>
                    </div>

                    @if(session('message'))
                    <div class="alert alert_success" id="alert">
                        <span class="close" data-dismiss='alert'></span>
                        <strong style="color: green; padding-left:1rem">{{ session('message') }}</strong>
                    </div>
                    @endif

                    {{-- Form for Adding or Editing Type --}}
                    <form class="row mb-2 mt-2" method="post" action="{{ route('course-type.storeOrUpdate') }}">
                        @csrf
                        <input type="hidden" name="id" id="typeId">
                        <input class="col-sm-7 offset-sm-1" type="text" name="title" id="typeTitleInput" placeholder="Add or Edit type" required>
                        <button type="submit" class="col-sm-2 offset-sm-1 btn btn-primary" id='type-btn-save'>Add New</button>
                    </form>

                    {{-- Type Table --}}
                    <table class="table table-hover my-0" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>$SL</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($courseTypes)
                            @foreach ($courseTypes as $key=>$type)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td>{{ $type->title }}</td>
                                <td>
                                    <button class="btn btn-success edit-btn-type" data-id="{{ $type->id }}">Edit</button>
                                    <form style="display: inline" action="{{route('course-type.delete', ['id'=>$type->id])}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('are you really want to delete this')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <h1>No Data</h1>
                            @endif
                        </tbody>
                    </table>
                </div>


            </div>

        </div>
    </section>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const editButtonsType = document.querySelectorAll('.edit-btn-type');
        editButtonsType.forEach(button => {
            button.addEventListener('click', function() {
                const typeId = this.getAttribute('data-id');
                const typeTitle = this.parentElement.previousElementSibling.textContent;
                const buttonSave = document.getElementById('type-btn-save');
                buttonSave.textContent = 'Update';
                document.getElementById('typeId').value = typeId;
                document.getElementById('typeTitleInput').value = typeTitle;
            });
        });
    });
</script>

@endsection