@extends('admin.layouts.app')
@section('main')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Product</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">General Form</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Create Product</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form action="{{route('products.store')}}" method="POST">
              @csrf
              <div class="card-body">
                <div class="form-group d-flex">
                  <div class="col-md-3">
                    <label for="product_category">Product Category</label>
                  </div>
                  <div class="col-md-9">
                    <select name="category_id" class="form-select">
                      @foreach($categories as $category)
                      <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="form-group d-flex">
                  <div class="col-md-6">
                    <label for="product_title">Product Title</label>
                    <input type="text" class="form-control" id="product_title" name="product_title">
                  </div>
                  <div class="col-md-6">
                    <label for="product_details_title">Product Details Title</label>
                    <input type="text" class="form-control" id="product_details_title" name="product_details_title">
                  </div>
                </div>
                <div class="form-group d-flex">
                  <div class="col-md-6">
                    <label for="product_des">Product Description</label>
                    <textarea name="product_des" id="product_des" cols="60" rows="6"></textarea>
                  </div>
                  <div class="col-md-6">
                    <label for="product_details_des">Product Details Description</label>
                    <textarea name="product_details_des" id="product_details_des" cols="60" rows="6"></textarea>
                  </div>
                </div>
                <div class="form-group d-flex">
                  <div class="col-md-6">
                    <label for="product_sales_mini_des">Product Sales Mini Description</label>
                    <textarea name="product_sales_mini_des" id="product_sales_mini_des" cols="60" rows="6"></textarea>
                  </div>
                  <div class="col-md-6">
                    <label for="product_sales_des">Product Sales Description</label>
                    <textarea name="product_sales_des" id="product_sales_des" cols="60" rows="6"></textarea>
                  </div>
                </div>
                <div class="form-group d-flex">
                  <div class="col-md-6">
                    <label for="product_benefit_des">Product Benefit Description</label>
                    <textarea name="product_benefit_des" id="product_benefit_des" cols="60" rows="6"></textarea>
                  </div>
                  <div class="col-md-6">
                    <label for="product_dashboard_des">Product Dashboard Description</label>
                    <textarea name="product_dashboard_des" id="product_dashboard_des" cols="60" rows="6"></textarea>
                  </div>
                </div>


                <div class="form-group">
                  <label for="product_regular_price">Product Regular Price</label>
                  <input type="number" class="form-control" name="product_regular_price" id="product_regular_price">
                </div>
                <div class="form-group">
                  <section class="content">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="card card-outline card-info">
                          <div class="card-header">
                            <h3 class="card-title">
                              Regular Price Features
                            </h3>
                          </div>
                          <!-- /.card-header -->
                          <div class="card-body">
                            <textarea id="summernote2" name="regular_price_feature">

                                </textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>
                </div>

                <div class="form-group">
                  <label for="product_premium_price">Product Premium Price</label>
                  <input type="number" class="form-control" name="product_primeum_price" id="product_premium_price">
                </div>
                <div class="form-group">
                  <section class="content">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="card card-outline card-info">
                          <div class="card-header">
                            <h3 class="card-title">
                              Premium Price Features
                            </h3>
                          </div>
                          <!-- /.card-header -->
                          <div class="card-body">
                            <textarea id="summernote" name="primeum_price_feature">

                                </textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>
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

        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
@endsection