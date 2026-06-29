@extends('admin.master')

@section('content')

<div class="container mt-3">

    <!-- BREADCRUMB / HEADER -->
    <div class="bg-body-secondary p-3 mb-3 rounded shadow-sm d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="me-2 text-danger fs-5">
                <i class="bx bx-file"></i>
            </span>
            <h5 class="mb-0 text-danger fw-semibold">PDF Notes</h5>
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

    <!-- ADD PDF CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0 fw-semibold">Add PDF</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pdf-notes.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row align-items-end">
                    
                    <!-- COURSE -->
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1" for="courseid">Select Course</label>
                        <select name="courseid" id="courseid" class="form-select" required>
                            <option value="" disabled selected>Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- NAME -->
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1" for="type">Name</label>
                        <input type="text" name="type" id="type" class="form-control" placeholder="Enter PDF Name" required>
                    </div>

                    <!-- FILE -->
                    <div class="col-md-4">
                        <label class="fw-semibold mb-1" for="element">File (PDF Only)</label>
                        <input type="file" name="element" id="element" class="form-control" accept="application/pdf" required>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="bx bx-plus"></i> Add Note
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- PDF NOTES LIST -->
    <h5 class="fw-bold mb-3 text-dark-emphasis">PDF Notes</h5>

    <!-- TABLE CARD -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="bg-body-secondary">
                            <th>Sr. No.</th>
                            <th>File</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notes as $note)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($note->file && file_exists(public_path($note->file)))
                                        <a href="{{ asset($note->file) }}" target="_blank" class="d-inline-block text-center text-decoration-none">
                                            <i class="bx bxs-file-pdf text-danger fs-1"></i>
                                            <div class="small text-muted">View PDF</div>
                                        </a>
                                    @else
                                        <span class="text-muted small">No File</span>
                                    @endif
                                </td>
                                <td>{{ $note->text }}</td>
                                <td>
                                    <!-- Assign Modal Trigger -->
                                    <button class="btn btn-warning btn-sm text-white me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $note->id }}" title="Assign">
                                        <i class="bx bx-pencil"></i> Assign
                                    </button>

                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.pdf-notes.delete', $note->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this PDF Note?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                            <i class="bx bx-trash"></i> Delete
                                        </button>
                                    </form>

                                    <!-- ASSIGN MODAL -->
                                    <div class="modal fade" id="edit{{ $note->id }}" tabindex="-1" aria-labelledby="editLabel{{ $note->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('admin.pdf-notes.update', $note->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editLabel{{ $note->id }}">Update PDF Assignment</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        
                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1">Name</label>
                                                            <input type="text" class="form-control" name="text" value="{{ $note->text }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1">Course</label>
                                                            <select name="courseid" class="form-select" required>
                                                                <option value="" disabled>Select Course</option>
                                                                @foreach($courses as $course)
                                                                    <option value="{{ $course->id }}" {{ $course->id == $note->courseid ? 'selected' : '' }}>{{ $course->course_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1 d-block">Current File</label>
                                                            @if($note->file && file_exists(public_path($note->file)))
                                                                <a href="{{ asset($note->file) }}" target="_blank" class="d-inline-block mb-2 text-decoration-none">
                                                                    <i class="bx bxs-file-pdf text-danger fs-3 align-middle"></i>
                                                                    <span class="small align-middle text-muted">View Current PDF</span>
                                                                </a>
                                                            @endif
                                                            <input type="file" name="file" class="form-control" accept="application/pdf">
                                                        </div>

                                                        <hr>

                                                        <b class="d-block mb-2">Select Target Centers</b>
                                                        <div class="border rounded p-3 bg-body-secondary" style="max-height: 200px; overflow-y: auto;">
                                                            @php
                                                                $assignedCentres = explode(',', $note->admin_ids);
                                                            @endphp
                                                            @forelse($centres as $centre)
                                                                <div class="form-check mb-2">
                                                                    <input type="checkbox" name="arr_admin_ids[]" value="{{ $centre->id }}" id="centre_assign_{{ $note->id }}_{{ $centre->id }}" class="form-check-input" {{ in_array($centre->id, $assignedCentres) ? 'checked' : '' }}>
                                                                    <label for="centre_assign_{{ $note->id }}_{{ $centre->id }}" class="form-check-label small">
                                                                        {{ $centre->name }} ({{ $centre->phone }})
                                                                    </label>
                                                                </div>
                                                            @empty
                                                                <span class="text-muted small">No centers available.</span>
                                                            @endforelse
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer bg-light-subtle">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-success btn-sm"><i class="bx bx-save"></i> Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END MODAL -->

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No PDF notes found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection