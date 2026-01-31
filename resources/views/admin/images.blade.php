{{-- @extends('layout')
@section('content') --}}

@php
$create_teams_description = App\Models\About\create_team_description::orderBy('id', 'ASC')->get();
@endphp
@extends('admin.layouts.app')
@section('main')

<div class="content-wrapper">
    <h2>Images for Details : <span class="text-primary">{{ $createTeamDescription->title }}</span> </h2>
    <a href="{{ route('aboutTeam.index') }}" class="btn btn-primary">Go Back</a>
    <div class="row mt-4">
        @foreach ($images as $image)
        <div class="col-md-3">
            <div class="card text-white bg-secondary mb-3" style="max-width: 20rem;">
                <div class="card-body text-center">
                    <img src="/storage/bulk_images/{{ $image->images }}" class="card-img-top">
                    <a href="{{ route('createTeamDescription.removeimages', $image->id) }}" class="btn btn-danger mt-2">Delete</a>
                    {{-- /createTeamDescription-images/remove_image/{{$image->id}} --}}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mb-3 row">
        @foreach ($create_teams_description as $create_teams_description)
        <label for="inputImage" class="col-sm-3 col-form-label">Event Images</label>
        <div class="col-sm-9">
            {{-- /ourEvent-images/add-image/{{$aboutourEvent->id}} --}}
            {{-- {{dd($aboutourEvent->id)}};
            {{route('aboutourEvent.addimages',['id'=>$aboutourEvent->id])}} --}}
            <form action="/createTeamDescription-images/add-image/{{ $create_teams_description->id }}" method="post" class="d-inline" enctype="multipart/form-data">
                @csrf
                <input type="file" class="form-control" id="inputImage" name="images[]" value="" multiple>
                <button type="submit" class="btn btn-info mt-2">Add</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
{{-- </x-users.layouts.admin_master> --}}
@endsection