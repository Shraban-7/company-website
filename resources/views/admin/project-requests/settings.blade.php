@extends('admin.layouts.app')
@section('title', 'Settings')
@section('main')

<div class="card mb-3">
    <div class="card-header">
        <h5 class="">Budget Range</h5>
        <form method="POST" action="{{ route('project-requests.budgetRange.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-5 mb-3 md-mb-0">
                    <input type="number" class="form-control" name="from" placeholder="Starting Range">
                </div>
                <div class="col-md-5 mb-3 md-mb-0">
                    <input type="number" class="form-control" name="to" placeholder="Ending Range">
                </div>
                <div class="col-md-2 mb-3 md-mb-0">
                    <button class="btn btn-primary w-100"> Add </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">From</th>
                    <th class="text-center">to</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach( $projectBudgets as $budget)
                <tr>
                    <td class="text-center budget_id">{{ $budget->id }} </td>
                    <td class="text-center budget_from">{{ $budget->from }} </td>
                    <td class="text-center budget_to">{{ $budget->to }} </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary editBtn">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="{{ route('project-requests.budgetRange.delete', $budget->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('This Budget Range Will Be Deleted')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <div class="row">
            <div class="col-md-3">
                <h5>Project Type</h5>
            </div>
            <div class="col-md-9">
                <form method="POST" action="{{ route('project-requests.projectType.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-9">
                            <input type="text" name="type" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" type="submit">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Project Type</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projectTypes as $projectType)
                <tr>
                    <td class="text-center id ">{{ $projectType->id}}</td>
                    <td class="text-center project_type ">{{ $projectType->type}}
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary typeEditBtn">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="{{ route('project-requests.projectType.delete', $projectType->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('This Project Type Will Be Deleted')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <div class="row">
            <div class="col-md-3">
                <h5>Starting Time</h5>
            </div>
            <div class="col-md-9">
                <form method="POST" action="">
                    @csrf
                    <div class="row">
                        <div class="col-md-9">
                            <input type="number" name="starting_time" class="form-control" placeholder="Starting Time (Week)" required>

                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" type="submit">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Starting Time</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projectStartingTimes as $time)
                <tr>
                    <td class="text-center">{{ $time->id}}</td>
                    <td class="text-center">{{ $time->starting_time}}
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="" class="btn btn-sm btn-outline-danger" onclick="return confirm('This Starting Time Will Be Deleted')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h5 class="">Number of Pages</h5>
        <form method="POST">
            @csrf
            <div class=" row">
                <div class="col-md-5 ">
                    <input type="number" class="form-control" placeholder="Starting Range">
                </div>
                <div class="col-md-5">
                    <input type="number" class="form-control" placeholder="Ending Range">
                </div>
                <div class="col-md-2 ">
                    <button class="btn btn-primary w-100"> Submit </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#SL</th>
                    <th>Budget Range</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Trident</td>
                    <td>Internet
                        Explorer 4.0
                    </td>
                    <td>Win 95+</td>
                </tr>
                <tr>
                    <td>Trident</td>
                    <td>Internet
                        Explorer 5.0
                    </td>
                    <td>Win 95+</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modals -->

<div class="modal fade" id="editBudgetRangeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="">Edit Budget Range</h1>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{ route('project-requests.budgetRange.update') }}">
                @CSRF
                <div class="modal-body">
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label class="form-label">Starting range</label>
                            <input type="text" class="form-control" name="from" id="budget_starting">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ending range</label>
                            <input type="text" class="form-control" name="to" id="budget_ending">
                            <input type="hidden" class="form-control" name="id" id="id">
                        </div>

                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-sm btn-primary mx-1">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editProjectTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="">Edit Project Type</h1>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{ route('project-requests.projectType.update') }}">
                @CSRF
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Project Type</label>
                        <input type="text" class="form-control" name="type" id="type">
                        <input type="hidden" class="form-control" name="id" id="type_id">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-sm btn-primary mx-1">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('footer')

<script>
    $('.editBtn').click(function() {

        var tableRow = $(this).parent().parent();
        var budgetId = tableRow.children('.budget_id').text();
        var budgetFrom = tableRow.children('.budget_from').text();
        var budgetTo = tableRow.children('.budget_to').text();

        $('#id').val(budgetId);
        $('#budget_starting').val(budgetFrom);
        $('#budget_ending').val(budgetTo);

        $('#editBudgetRangeModal').modal('show');
    });

    $('.typeEditBtn').click(function() {

        var tableRow = $(this).parent().parent();
        var typeId = tableRow.children('.id').text();
        var projectType = tableRow.children('.project_type').text();

        $('#type_id').val(typeId);
        $('#type').val(projectType);

        $('#editProjectTypeModal').modal('show');
    });
</script>

@endpush

@endsection