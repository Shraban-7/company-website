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
                            <h3 class="card-title">Create Package</h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm">
                                    <a href="{{route('packages.index')}}">
                                        <button type="button" class="btn btn-light">All Packages</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="quickForm" action="{{route('packages.store')}}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Package Name</label>
                                    <input type="text" name="name" class="form-control" id="name">
                                    @error('name')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group d-flex">
                                    <div class="col-md-6">
                                        <label for="validity">Validity</label>
                                        <input type="number" class="form-control" id="validity" name="validity">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="price">Price</label>
                                        <input type="number" class="form-control" id="price" name="price">
                                    </div>
                                </div>
                                <div class="form-group d-flex">
                                    <div class="col-md-6">
                                        <label for="monthly_commission">Monthly commission</label>
                                        <input type="number" class="form-control" id="monthly_commission" name="monthly_commission">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="referral_commission">Referral commission</label>
                                        <input type="number" class="form-control" id="referral_commission" name="referral_commission">
                                    </div>
                                </div>
                                <div class="form-group d-flex">
                                    <div class="col-md-6">
                                        <label for="benificial_basic">Benificial Basic</label>
                                        <input type="number" class="form-control" id="benificial_basic" name="benificial_basic">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="offer_limit">Daily Offer Limit</label>
                                        <input type="number" class="form-control" id="offer_limit" name="offer_limit">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="image">Package Image</label>
                                    <input type="file" name="image" class="form-control" id="image">
                                    @error('image')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <h4 class="py-2 text-info">Packages Features</h4>
                                <div class="custom-control custom-checkbox pb-2">
                                    <input name="checkbox1" class="custom-control-input" type="checkbox" id="customCheckbox1" value="option1">
                                    <label for="customCheckbox1" class="custom-control-label">Use in a single end product</label>
                                </div>
                                <div class="custom-control custom-checkbox pb-2">
                                    <input name="checkbox2" class="custom-control-input" type="checkbox" id="customCheckbox2" value="option1">
                                    <label for="customCheckbox2" class="custom-control-label">Use in a free end product</label>
                                </div>
                                <div class="custom-control custom-checkbox pb-2">
                                    <input name="checkbox3" class="custom-control-input" type="checkbox" id="customCheckbox3" value="option1">
                                    <label for="customCheckbox3" class="custom-control-label">Use in an end product that's sold</label>
                                </div>
                                <div class="custom-control custom-checkbox pb-2">
                                    <input name="checkbox4" class="custom-control-input" type="checkbox" id="customCheckbox4" value="option1">
                                    <label for="customCheckbox4" class="custom-control-label">On-demand products/services</label>
                                </div>
                                <div class="custom-control custom-checkbox pb-2">
                                    <input name="checkbox5" class="custom-control-input" type="checkbox" id="customCheckbox5" value="option1">
                                    <label for="customCheckbox5" class="custom-control-label">Use in stock items/templates</label>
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