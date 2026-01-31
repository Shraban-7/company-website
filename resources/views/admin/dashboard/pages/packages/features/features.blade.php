@extends('admin.layouts.app')
@section('main')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="d-flex justify-content-between px-2">
        <div class="">
          <h4>Package</h4>
        </div>
        <div class="">
          <a href="{{route('package-features.create')}}">
            <button type="button" class="btn btn-block btn-info">Add Package Features</button>
          </a>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
</div>
<!-- /.content-wrapper -->
@endsection