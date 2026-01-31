@extends('admin.layouts.app')
@section('title', 'Requests')
@section('main')

<div class="card">
  <div class="card-header">
    <h3 class="card-title">All Project Request</h3>
  </div>
  <div class="card-body" style="overflow-x: auto">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th style="min-width: 50px;" class="text-center">ID</th>
          <th style="min-width: 150px;" class="text-center">Name</th>
          <th style="min-width: 150px;" class="text-center">Email</th>
          <th style="min-width: 150px;" class="text-center">Phone</th>
          <th style="min-width: 150px;" class="text-center">Company Name</th>
          <th style="min-width: 150px;" class="text-center">Address</th>
          <th style="min-width: 150px;" class="text-center">Budget Range</th>
          <th style="min-width: 150px;" class="text-center">Time Period</th>
          <th style="min-width: 150px;" class="text-center">Project Type</th>
          <th style="min-width: 150px;" class="text-center">Country</th>
          <th style="min-width: 150px;" class="text-center">Pages</th>
          <th style="min-width: 150px;" class="text-center">Similar Site</th>
          <th style="min-width: 150px;" class="text-center">Hosting</th>
          <th style="min-width: 150px;" class="text-center">Domain</th>
          <th style="min-width: 150px;" class="text-center">Content</th>
          <th style="min-width: 150px;" class="text-center">Logo</th>
          <th style="min-width: 150px;" class="text-center">Details</th>
          <th style="min-width: 150px;" class="text-center">Files</th>
          <th style="min-width: 150px;" class="text-center">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($requests as $projectReq)
        <tr>
          <td>{{ $projectReq->id }}</td>
          <td>{{ $projectReq->full_name }}</td>
          <td>{{ $projectReq->email }}</td>
          <td>{{ $projectReq->phone }}</td>
          <td>{{ $projectReq->company_name }}</td>
          <td>{{ $projectReq->address }}</td>
          <td>{{ $projectReq->budget_range }}</td>
          <td>{{ $projectReq->time_period }}</td>
          <td>{{ $projectReq->project_type }}</td>
          <td>{{ $projectReq->country }}</td>
          <td>{{ $projectReq->pages }}</td>
          <td>{{ $projectReq->similar_sites }}</td>
          <td>
            @if ($projectReq->has_hosting === 1)
            <span class="badge badge-success">Yes</span>
            @elseif($projectReq->has_hosting === 0)
            <span class="badge badge-danger">No</span>
            @endif
          </td>
          <td>
            @if ($projectReq->has_domain === 1)
            <span class="badge badge-success">Yes</span>
            @elseif($projectReq->has_domain === 0)
            <span class="badge badge-danger">No</span>
            @endif
          </td>
          <td>
            @if ($projectReq->has_content === 1)
            <span class="badge badge-success">Yes</span>
            @elseif($projectReq->has_content === 0)
            <span class="badge badge-danger">No</span>
            @endif
          </td>
          <td>
            @if ($projectReq->has_logo === 1)
            <span class="badge badge-success">Yes</span>
            @elseif($projectReq->has_logo === 0)
            <span class="badge badge-danger">No</span>
            @endif
          </td>
          <td>{{$projectReq->details}}</td>
          <td>
            @foreach ($projectReq->files as $item)
            <iframe src="{{url('').'/'.$item->path}}" frameborder="0"></iframe>
            @endforeach
          </td>
          <td>
            <div class="d-flex justify-content-evenly">
              <button type="button" class="btn btn-outline-success">Accept</button>

              <button type="button" class="btn btn-outline-danger">Reject</button>
            </div>
          </td>
        </tr>
        @endforeach

      </tbody>
    </table>
  </div>
</div>

@endsection