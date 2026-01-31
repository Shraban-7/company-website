@extends('admin.layouts.app')
@section('title', 'Services')
@section('main')

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5>Services</h5>
    <a href="{{route('services.create')}}" class="btn btn-success btn-sm">Add Service</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th style="width: 10px">#Sl</th>
            <th class="text-center">Title</th>
            <th class="text-center">Description</th>
            <th class="text-center">Icon</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($services as $service)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $service->title }}</td>
            <td style="max-width: 150px;">{{ $service->short_description }}</td>
            <td style="max-width: 150px;"><img src="{{asset('storage/'. $service->icon)}}" alt="img" height="50px" width="50px"></td>
            <td>
                <div class="d-flex justify-content-evenly">
                    <!-- <a href="{{ route('services.show', $service->id) }}"
                                    class="btn btn-outline-success"><i
                                        class="fa-regular fa-eye"></i></a> --}}
                                <a type="button" class="btn btn-outline-success"
                                    data-toggle="modal" data-target="#exampleModal">
                                    <i
                                        class="fa-regular fa-eye"></i>
                                </a>
                                @include('admin.service.show', ['modalId' => 'exampleModal', 'modalTitle' => 'Service', 'modalBody' => 'This is the body of the modal.']) -->
                    <!-- Edit -->
                    <a href="{{ route('services.edit', $service->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>

                    <form action="{{ route('services.delete', $service->id) }}" method="">
                        @csrf
                        <button data-tooltip-target="delete-button" class="btn btn-sm btn-outline-danger" data-toggle="tooltip" data-placement="top">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection