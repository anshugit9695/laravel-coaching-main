@extends('centre.master')

@section('content')

<div class="container-fluid">

    <!-- BREADCRUMB / HEADER -->
    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="text-danger">
                <i class="fa fa-file"></i> Seating Plan
            </h4>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- ADD SEATING PLAN CARD -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0">Add Seating Plan</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('centre.seating-plan.store') }}">
                @csrf
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="min-width: 200px;">Time</th>
                                @for($i=1; $i<=30; $i++)
                                    <th style="min-width: 180px;">PC{{ $i }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select class="form-control" name="time" required>
                                        <option value="">Select Time</option>
                                        @php
                                            $times = ['06:00-07:00','07:00-08:00','08:00-09:00','09:00-10:00','10:00-11:00','11:00-12:00','12:00-01:00','01:00-02:00','02:00-03:00','03:00-04:00','04:00-05:00','05:00-06:00'];
                                        @endphp
                                        @foreach($times as $time)
                                            <option value="{{ $time }}">{{ $time }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                @for($i=1; $i<=30; $i++)
                                    <td>
                                        <select class="form-control" name="pc{{ $i }}">
                                            <option value="">Select Student</option>
                                            @foreach($students as $student)
                                                <option value="{{ $student->name }}">{{ $student->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                @endfor
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="fa fa-plus"></i> Add Seating Plan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SEATING PLAN LIST -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h5 class="mb-0">Seating Plan List</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                <table class="table table-bordered table-striped align-middle mb-0 text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>S.No.</th>
                            <th class="text-info" style="min-width: 200px;">Time</th>
                            @for($i=1; $i<=30; $i++)
                                <th class="text-info" style="min-width: 180px;">PC{{ $i }}</th>
                            @endfor
                            <th style="min-width: 120px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cittings as $index => $citting)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $citting->time }}</td>
                                @for($i=1; $i<=30; $i++)
                                    @php $pcKey = 'pc'.$i; @endphp
                                    <td>{{ $citting->$pcKey }}</td>
                                @endfor
                                <td class="text-nowrap">
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $citting->id }}" title="Edit">
                                        <i class="fa fa-pencil"></i> Edit
                                    </button>
                                    
                                    <form action="{{ route('centre.seating-plan.delete', $citting->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this seating plan?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Modal is rendered outside the table -->
                        @empty
                            <tr>
                                <td colspan="33" class="text-center">No Seating Plans Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- EDIT MODALS -->
@foreach($cittings as $citting)
    <div class="modal fade" id="editModal{{ $citting->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $citting->id }}" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel{{ $citting->id }}">Update Seating Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('centre.seating-plan.update', $citting->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-bordered text-center align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 200px;">Time</th>
                                        @for($i=1; $i<=30; $i++)
                                            <th style="min-width: 180px;">PC{{ $i }}</th>
                                        @endfor
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select class="form-control" name="time" required>
                                                <option value="">Select Time</option>
                                                @foreach($times as $time)
                                                    <option value="{{ $time }}" {{ $citting->time == $time ? 'selected' : '' }}>{{ $time }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        @for($i=1; $i<=30; $i++)
                                            @php $pcKey = 'pc'.$i; @endphp
                                            <td>
                                                <select class="form-control" name="pc{{ $i }}">
                                                    <option value="">Select Student</option>
                                                    @foreach($students as $student)
                                                        <option value="{{ $student->name }}" {{ $citting->$pcKey == $student->name ? 'selected' : '' }}>{{ $student->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        @endfor
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3 text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection
