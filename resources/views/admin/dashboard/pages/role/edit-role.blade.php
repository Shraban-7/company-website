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
              <h3 class="card-title">Update Roles</h3>
              <div class="card-tools">
                <div class="input-group input-group-sm" style="width: 150px;">
                  <a href="{{route('roles.index')}}">
                    <button type="button" class="btn btn-light">All Roles</button>
                  </a>
                </div>
              </div>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" action="{{route('roles.update',$role->id)}}" method="POST">
              @method('PUT')
              @csrf
              <div class="card-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Name</label>
                  <input type="text" name="name" value="{{old('name', $role->name)}}" class="form-control" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <div>
                    <label for="exampleInputEmail1">Assign Roles</label>
                  </div>
                  @foreach ($permissions as $permission)
                  <div class="icheck-primary d-inline m-2 cursor-pointer">
                    <input type="checkbox" value="{{$permission->id}}" name="permission[]" id="checkbox{{$permission->id}}" class="cursor-pointer" role='button' @if (in_array($permission->id, $data)) checked

                    @endif>
                    <label for="checkbox{{$permission->id}}" class="cursor-pointer" role='button'>
                      {{$permission->name}}
                    </label>
                  </div>
                  @endforeach
                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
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
</div>
@endsection