@extends('admin.layouts.app')
@section('title','Service Informations')
@section('main')

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5>Informations</h5>
    <a href="{{route('services.informations.create')}}" class="btn btn-success btn-sm">Create New</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th style="width: 10px">#Sl</th>
            <th class="text-center">Head Title</th>
            <th class="text-center">Main Title</th>
            <th class="text-center">Main Description</th>
            <th class="text-center">Industry Title</th>
            <th class="text-center">Industry Description</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @php
        $sl = 1;
        @endphp
        @foreach ($serviceInformations as $serviceInformation)
        <tr>
            <td>{{$sl++}}</td>
            <td>{{$serviceInformation->head_title}}</td>
            <td>{{$serviceInformation->main_title}}</td>
            <td>{{$serviceInformation->main_description}}</td>
            <td>{{$serviceInformation->industry_title}}</td>
            <td>{{$serviceInformation->industry_description}}</td>
            <td>
                <div class="d-flex justify-content-evenly">
                    <a href="{{route('services.informations.edit', $serviceInformation->id)}}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{route('services.informations.delete', $serviceInformation->id)}}" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection