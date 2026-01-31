@extends('admin.layouts.app')
@section('main')

<div class="row">
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">Project Budget Range</h5>
      <form method="POST" action="{{route('project-budget.store')}}">
        @csrf
        <div class=" row form-group">
          <div class="col-md-6">
            <input type="number" name="budget_start" class="form-control m-2" id="exampleInputEmail1" placeholder="Start value">
          </div>
          <div class="col-md-6 d-flex">
            <input type="number" name="budget_end" class="form-control m-2" id="exampleInputEmail1" placeholder="End value">
            <button class="btn btn-primary my-2"> Submit </button>
          </div>
        </div>
      </form>
    </div>
    <div class="card-body">

      <table class="table table-bordered">
        <thead>
          <tr>
            <th style="width: 10px">#Sl</th>
            <th class="text-center">Budget Range</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @php
          $sl = 1;
          @endphp
          @foreach ($budgets as $budget)
          <tr>
            <td>{{$sl++}}</td>
            <td>TK {{$budget->budget_start}} - TK {{$budget->budget_end}}</td>
            <td>
              <div class="d-flex justify-content-evenly">
                <a data-tooltip-target="edit-button" data-toggle="tooltip" data-placement="top" class="btn btn-outline-primary" href="{{route('project-budget.edit', $budget->id)}}">
                  <i class="fas fa-edit"></i>
                </a>

                <form action="{{route('project-budget.destroy', $budget->id)}}" method="post">
                  @method('DELETE')
                  @csrf
                  <button data-tooltip-target="delete-button" class="btn btn-outline-danger" data-toggle="tooltip" data-placement="top">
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