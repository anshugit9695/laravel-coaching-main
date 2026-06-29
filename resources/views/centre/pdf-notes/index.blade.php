@extends('centre.master')

@section('content')
<div class="container-fluid">

    <!-- BREADCRUMB / HEADER -->
    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="text-danger">
                <i class="fa fa-cubes"></i> PDF Notes
            </h4>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
        </div>
    @endif

    <!-- ADD PDF NOTE -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0">Add PDF Note</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('centre.pdf-notes.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row align-items-end">
                    
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1">Select Course</label>
                        <select name="courseid" class="form-control" required>
                            <option value="" disabled selected>Select Course</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->course->id }}" {{ isset($course_id) && $course_id == $c->course->id ? 'selected' : '' }}>
                                    {{ $c->course->course_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1">Name</label>
                        <input type="text" name="type" class="form-control" placeholder="Enter PDF Name" required>
                    </div>

                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1">File (PDF Only)</label>
                        <input type="file" name="element" class="form-control" accept="application/pdf" required>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="fa fa-plus"></i> Add PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- PDF NOTES LIST -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h5 class="mb-0">PDF Notes List</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Sr. No.</th>
                            <th>File</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notes as $note)
                            @php
                                $fileUrl = '';
                                if ($note->file) {
                                    if (str_starts_with($note->file, 'upload/')) {
                                        $fileUrl = asset($note->file);
                                    } else {
                                        $fileUrl = asset('storage/' . $note->file);
                                    }
                                }
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($note->file)
                                        <a href="{{ $fileUrl }}" target="_blank" class="d-inline-block text-center text-decoration-none">
                                            <i class="fa fa-file-pdf-o text-danger" style="font-size: 40px;"></i>
                                            <div class="small text-muted mt-1">View PDF</div>
                                        </a>
                                    @else
                                        <span class="text-muted small">No File</span>
                                    @endif
                                </td>
                                <td>{{ $note->text }}</td>
                                <td>
                                    <!-- Assign Students Button -->
                                    <button class="btn btn-warning btn-sm me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#assignModal{{ $note->id }}">
                                        <i class="fa fa-users"></i> Assign Students
                                    </button>

                                     <!-- Edit / Delete Buttons (Only if uploaded by this center) -->
                                     @if($note->center_id == Auth::guard('centre')->id())
                                         <button class="btn btn-primary btn-sm me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $note->id }}">
                                             <i class="fa fa-pencil"></i> Edit
                                         </button>
                                         <a href="{{ route('centre.pdf-notes.delete', $note->id) }}" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Are you sure you want to delete this PDF Note?');">
                                             <i class="fa fa-trash"></i> Delete
                                         </a>

                                         <!-- EDIT MODAL -->
                                         <div class="modal fade" id="editModal{{ $note->id }}" tabindex="-1" aria-hidden="true">
                                             <div class="modal-dialog modal-dialog-centered">
                                                 <div class="modal-content text-left">
                                                     <form method="POST" action="{{ route('centre.pdf-notes.update', $note->id) }}" enctype="multipart/form-data">
                                                         @csrf
                                                         @method('PUT')
                                                         <div class="modal-header">
                                                             <h5 class="modal-title text-dark">Update PDF Note</h5>
                                                             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                         </div>
                                                         <div class="modal-body text-start">
                                                             
                                                             <div class="mb-3">
                                                                 <label class="fw-semibold mb-1 text-dark">Name</label>
                                                                 <input type="text" class="form-control" name="text" value="{{ $note->text }}" required>
                                                             </div>

                                                             <div class="mb-3">
                                                                 <label class="fw-semibold mb-1 text-dark">Course</label>
                                                                 <select name="courseid" class="form-control" required>
                                                                     <option value="" disabled>Select Course</option>
                                                                     @foreach($courses as $c)
                                                                         <option value="{{ $c->course->id }}" {{ $c->course->id == $note->courseid ? 'selected' : '' }}>
                                                                             {{ $c->course->course_name }}
                                                                         </option>
                                                                     @endforeach
                                                                 </select>
                                                             </div>

                                                             <div class="mb-3">
                                                                 <label class="fw-semibold mb-1 d-block text-dark">Or Replace PDF File</label>
                                                                 @if($note->file)
                                                                     <div class="mb-2 small text-muted">
                                                                         <i class="fa fa-file-pdf-o text-danger fs-5 align-middle"></i>
                                                                         <span class="align-middle">Current file: {{ basename($note->file) }}</span>
                                                                     </div>
                                                                 @endif
                                                                 <input type="file" name="file" class="form-control" accept="application/pdf">
                                                             </div>

                                                         </div>
                                                         <div class="modal-footer">
                                                             <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                                             <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-save"></i> Save Changes</button>
                                                         </div>
                                                     </form>
                                                 </div>
                                             </div>
                                         </div>
                                         <!-- END EDIT MODAL -->
                                     @endif

                                    <!-- ASSIGN MODAL -->
                                    <div class="modal fade" id="assignModal{{ $note->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content text-left">
                                                <form method="POST" action="{{ route('centre.pdf-notes.assign-students') }}">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $note->id }}">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Assign Students</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <b class="d-block mb-2 text-dark">Select Students</b>
                                                        
                                                        <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto; background-color: #f9f9f9; color: #333;">
                                                            @php
                                                                $assignedStudents = \App\Models\CategoryStudent::where('admin_id', Auth::guard('centre')->id())
                                                                    ->where('category2_id', $note->id)
                                                                    ->value('student_ids');
                                                                $arr_student_ids_pre = explode(',', $assignedStudents ?? '');
                                                            @endphp
                                                            <table class="table table-striped table-hover mb-0">
                                                                @forelse($students as $student)
                                                                    <tr>
                                                                        <td width="30">
                                                                            <input type="checkbox" name="arr_student_ids[]" value="{{ $student->stu_id }}" id="stu_assign_{{ $note->id }}_{{ $student->stu_id }}" {{ in_array($student->stu_id, $arr_student_ids_pre) ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td>
                                                                            <label for="stu_assign_{{ $note->id }}_{{ $student->stu_id }}" class="mb-0 fw-normal small w-100 cursor-pointer text-dark">
                                                                                <strong>Roll No:</strong> {{ $student->stu_id }}<br>
                                                                                <strong>Name:</strong> {{ $student->name }} ({{ $student->mobile }})
                                                                            </label>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td class="text-center text-muted small py-3">No students found.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-save"></i> Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END ASSIGN MODAL -->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No PDF notes found for this course.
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
