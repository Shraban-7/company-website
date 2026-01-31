@extends('admin.layouts.app')
@section('main')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper overflow-x-hidden">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Course Registration</h1>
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

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">


                    <div class="card">
                        <div class="card-header d-flex justify-content-center">
                            {{-- <h3 class="card-title">DataTable with default features</h3> --}}
                            <button class="btn btn-success m-0">Accepted Candidates</button>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body" style="overflow-x: auto">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#SL</th>
                                        <th style="min-width: 150px;" class="text-center">Course</th>
                                        <th style="min-width: 150px;" class="text-center">Payment</th>
                                        <th style="min-width: 150px;" class="text-center">Name/Father/Mother</th>
                                        {{-- <th style="min-width: 150px;" class="text-center">Father's Name</th>
                    <th style="min-width: 150px;" class="text-center">Mother's Name</th> --}}
                                        <th style="min-width: 150px;" class="text-center">Date of Birth</th>
                                        <th style="min-width: 150px;" class="text-center">Email/Phone</th>
                                        {{-- <th style="min-width: 150px;" class="text-center">Phone</th> --}}
                                        <th style="min-width: 150px;" class="text-center">Gender</th>
                                        <th style="min-width: 200px;" class="text-center">Online/Offline</th>
                                        <th style="min-width: 200px;" class="text-center">Identification Type</th>
                                        {{-- <th style="min-width: 150px;" class="text-center">Identification No</th> --}}
                                        <th style="min-width: 150px;" class="text-center">Address</th>
                                        {{-- <th style="min-width: 150px;" class="text-center">Upazila</th>
                    <th style="min-width: 250px;" class="text-center">House No</th>
                    <th style="min-width: 150px;" class="text-center">Post Office</th> --}}
                                        <th style="min-width: 200px;" class="text-center">Education Qualification</th>
                                        <th style="min-width: 150px;" class="text-center">Have Computer</th>
                                        <th style="min-width: 250px;" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $sl = 1;
                                    @endphp
                                    @foreach ($registrations as $registration)
                                    <tr>
                                        <td>{{ $sl++ }}</td>
                                        <td>{{ $registration->course->title }}</td>
                                        <td>
                                            {{ $registration->on_office == 1 ? 'Pending' : 'Pending Confirmation' }}
                                            <br>
                                            {{-- <a href="" class="btn btn-success items-center">Status</a> --}}
                                            <a class="btn btn-success" data-toggle="modal" data-target="#exampleModal{{ $registration->id }}">Status
                                            </a>
                                            @php
                                            if ($registration->transaction_status && $registration->transaction_status->transaction_screenshot) {
                                            $status = 1;
                                            } else {
                                            $status = 0;
                                            }
                                            @endphp

                                            @include('admin.course.transaction.transaction', [
                                            'modalId' => 'exampleModal' . $registration->id,
                                            'modalTitle' => 'Transaction Status',
                                            'candidate_id' => $registration->id,
                                            'course_title' => $registration->course->title,
                                            'status' => $status ? 1 : 0,
                                            ])
                                        </td>
                                        <td>{{ $registration->student_name }}<br>{{ $registration->father_name }}<br>{{ $registration->mother_name }}
                                        </td>
                                        <td>{{ $registration->dob }}</td>
                                        <td>{{ $registration->email }}<br>{{ $registration->phone }}</td>
                                        <td>{{ $registration->gender }}</td>
                                        <td>
                                            @if ($registration->phy_handi === 1)
                                            <span class="badge badge-success">Online</span>
                                            @elseif($registration->phy_handi === 0)
                                            <span class="badge badge-danger">Offline</span>
                                            @endif
                                        </td>
                                        <td>{{ $registration->identification_type }}:<br>{{ $registration->identification_no }}
                                        </td>
                                        <td>{{ $registration->home_district }}, {{ $registration->upazila }},
                                            PO:{{ $registration->post_office }}, {{ $registration->address }}</td>
                                        <td>{{ $registration->education }}</td>
                                        <td>
                                            @if ($registration->have_computer === 1)
                                            <span class="badge badge-success">Yes</span>
                                            @elseif($registration->have_computer === 0)
                                            <span class="badge badge-danger">No</span>
                                            @endif
                                        </td>
                                        <td class="d-flex justify-content-around">
                                            <div><a href="{{ route('course-registration.generate-pdf', ['id' => $registration->id]) }}"><button type="button" class="btn btn-outline-info">PDF</button></a>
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
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
@endsection