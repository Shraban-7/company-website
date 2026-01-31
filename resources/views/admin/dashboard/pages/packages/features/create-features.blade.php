@extends('admin.layouts.app')
@section('main')
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-8 mt-5 mx-auto">
          <!-- jquery validation -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Create Package Features</h3>
              <div class="card-tools">
                <div class="input-group input-group-sm">
                  <a href="{{route('packages.index')}}">
                    <button type="button" class="btn btn-light">All Package Features</button>
                  </a>
                </div>
              </div>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form id="quickForm" action="{{route('package-features.store')}}" method="POST">
              @csrf
              <div class="card-body">
                <div class="form-group">
                  <label for="name">Package Features Name</label>
                  <input type="text" name="name" class="form-control" id="name">
                  @error('name')
                  <div class="text-danger">
                    {{ $message }}
                  </div>
                  @enderror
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