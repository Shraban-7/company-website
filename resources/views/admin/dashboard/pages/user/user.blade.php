@extends('admin.layouts.app')
@section('main')
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">


        @if (session('success'))
        <div class="d-flex justify-content-end">
          <div class="alert alert-primary " role="alert" style="width: 400px">
            {{session('success')}}
          </div>
        </div>
        @endif

        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">All User</h3>


              <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 150px;">
                  <a href="{{route('user.create')}}">
                    <button type="button" class="btn btn-outline-info">Create User</button>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body ">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th style="width: 200px" class="text-center">ID</th>
                  <th style="width: 200px" class="text-center">User Name</th>
                  <th style="width: 200px" class="text-center">User Email</th>
                  <th style="width: 400px" class="text-center">User Role</th>
                  <th style="width: 200px" class="text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($users as $user)
                <tr>
                  <td class="text-center">1</td>
                  <td class="text-center">{{$user->name}}</td>
                  <td class="text-center">{{$user->email}}</td>
                  <td class="text-center">
                    @foreach ($user->roles as $item)

                    <span class="badge text-bg-success text-md mx-2 mb-2">{{$item->name}}</span>
                    @endforeach
                  </td>
                  <td>
                    <div class="d-flex justify-content-evenly">
                      <a data-tooltip-target="edit-button" data-toggle="tooltip" data-placement="top" class="btn btn-outline-primary" href="{{route('user.edit', $user->id)}}">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form action="{{route('user.destroy', $user->id)}}" method="post">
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
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
    </div>
</div><!-- /.container-fluid -->
</section>
<!-- /.content -->
</div>

@endsection