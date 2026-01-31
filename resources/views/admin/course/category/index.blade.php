@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Course Category</h1>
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
                                <h5 class="card-title mb-0">Categories</h5>
                            </div>
                            <div class="col">
                                <h5 class="d-flex justify-content-center">Total {{count($courseCategories)}} Categories</h5>
                            </div>
                        </div>
                    </div>

                    @if(session('message'))
                    <div class="alert alert_success" id="alert">
                        <span class="close" data-dismiss='alert'></span>
                        <strong style="color: green; padding-left:1rem">{{ session('message') }}</strong>
                    </div>
                    @endif

                    {{-- Form for Adding or Editing Category --}}
                    <form class="row mb-2 mt-2" method="post" action="{{ route('course-category.storeOrUpdate') }}">
                        @csrf
                        <input type="hidden" name="id" id="categoryId">
                        <input class="col-sm-7 offset-sm-1" type="text" name="title" id="categoryTitleInput" placeholder="Add or Edit Category" required>
                        <button type="submit" class="col-sm-2 offset-sm-1 btn btn-primary" id='category-btn-save'>Add New</button>
                    </form>

                    {{-- Category Table --}}
                    <table class="table table-hover my-0" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>$SL</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($courseCategories)
                            @foreach ($courseCategories as $key=>$category)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td>{{ $category->title }}</td>
                                <td>
                                    <button class="btn btn-success edit-btn-category" data-id="{{ $category->id }}">Edit</button>
                                    <form style="display: inline" action="{{route('course-category.delete', ['id'=>$category->id])}}" method="post">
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
        const editButtonsCategory = document.querySelectorAll('.edit-btn-category');
        editButtonsCategory.forEach(button => {
            button.addEventListener('click', function() {
                const categoryId = this.getAttribute('data-id');
                const categoryTitle = this.parentElement.previousElementSibling.textContent;
                const buttonSave = document.getElementById('category-btn-save');
                buttonSave.textContent = 'Update';
                document.getElementById('categoryId').value = categoryId;
                document.getElementById('categoryTitleInput').value = categoryTitle;
            });
        });
    });
</script>

@endsection