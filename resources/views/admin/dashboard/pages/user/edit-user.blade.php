@extends('admin.layouts.app')
@section('main')
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- jquery validation -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Edit User</h3>
              <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 150px;">
                  <a href="{{route('user.index')}}">
                    <button type="button" class="btn btn-light">All User</button>
                  </a>
                </div>
              </div>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" action="{{route('user.update', $user->id)}}" method="POST">
              @method('PUT')
              @csrf
              <div class="card-body">
                <div class="form-group">
                  <label for="name">User Name</label>
                  <input type="text" name="name" class="form-control" id="name" value="{{old('name',$user->name)}}">
                  @error('name')
                  <div class="text-danger">
                    {{ $message }}
                  </div>
                  @enderror
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" name="email" class="form-control" id="exampleInputEmail1" value="{{old('email',$user->email)}}">
                  @error('email')
                  <div class="text-danger">
                    {{ $message }}
                  </div>
                  @enderror
                </div>
                <div class="form-group">
                  <label>Role</label>
                  <select class="form-control select2" name="role" style="width: 100%;">
                    <option selected="selected" disabled>Select a role</option>
                    @foreach ($roles as $role)
                    <option value="{{$role->name}}" @if (in_array($role->id, $data)) selected

                      @endif>{{$role->name}}</option>
                    @endforeach
                  </select>
                  @error('role')
                  <div class="text-danger">
                    {{ $message }}
                  </div>
                  @enderror
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Password</label>
                  <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                  @error('password')
                  <div class="text-danger">
                    {{ $message }}
                  </div>
                  @enderror
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword2">Confirm Password</label>
                  <input type="password" name="password_confirmation" class="form-control" id="exampleInputPassword2">
                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
          <!-- /.card -->
        </div>
        <!--/.col (left) -->
        <!-- right column -->
        <div class="col-md-6">

        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
  <!-- /.content -->
</div>
@endsection