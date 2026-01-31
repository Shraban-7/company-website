@extends('admin.layouts.app')
@section('main')

<div class="row">
  <div class="card">
    <div class="card-header">
      <div class="row">
        <div class="col-md-3 mt-1">
          <h5 class="mb-0">Project Type</h5>
        </div>
        <div class="col-md-9">
          <form method="POST" action="{{route('project-type.store')}}">
            @csrf
            <div class="input-group">
              <input type="text" name="project_type" class="form-control" required>
              <button class="btn btn-primary" type="submit">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="card-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th style="width: 10px">#Sl</th>
            <th class="text-center">Project Type</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @php
          $sl = 1;
          @endphp
          @foreach ($project_type as $type)
          <tr>
            <td>{{$sl++}}</td>
            <td>{{$type->project_type}}</td>
            <td>
              <div class="d-flex justify-content-center">
                <a data-tooltip-target="edit-button" data-toggle="tooltip" data-placement="top" class="btn btn-outline-primary btn-sm" href="{{route('project-type.edit', $type->id)}}">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{route('project-type.destroy', $type->id)}}" method="post">
                  @method('DELETE')
                  @csrf
                  <button data-tooltip-target="delete-button" class="btn btn-outline-danger btn-sm ms-2" data-toggle="tooltip" data-placement="top">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection