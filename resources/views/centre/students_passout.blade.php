@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Passout Students</h4>
            </div>

            <div class="card-body">

                <form method="GET">

                    <div class="row">

                        <div class="col-md-6">
                            <label>Search Here</label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search Name/Phone/Roll No">
                        </div>

                        <div class="col-md-3 mt-4">
                            <button type="submit" class="btn btn-success">
                                Search
                            </button>
                        </div>

                    </div>

                </form>

                <hr>

                <h5>Students</h5>

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Roll</th>
                            <th>Reg.</th>
                            <th>Status</th>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Mobile</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($students as $student)
                            <tr>

                                <td>
                                    {{ $students->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    SKI{{ $student->stu_id }}
                                </td>

                                <td>
                                    REG{{ $student->stu_id }}
                                </td>

                                <td>
                                    @if ($student->status == 1)
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($student->image)
                                        <img src="{{ asset($student->image) }}" width="45" height="45"
                                            class="rounded">

                                        <br>
                                    @endif

                                    {{ $student->name }}
                                </td>

                                <td>
                                    {{ $student->courseData->course_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $student->mobile }}
                                </td>

                                <td>

                                    <a href="{{ route('centre.manual.semester', $student->stu_id) }}"
                                        class="btn btn-warning btn-sm mb-1" target="_blank">
                                        Manual Marksheet
                                    </a>

                                    {{-- <a href="{{ route('centre.manual.certificate', $student->stu_id) }}"
                                        class="btn btn-info btn-sm mb-1" target="_blank">
                                        Manual Certificate
                                    </a> --}}

                                    <a href="{{ route('centre.students.edit', $student->stu_id) }}"
                                        class="btn btn-success btn-sm">
                                        Edit
                                    </a>

                                    {{-- <form action="{{ route('centre.students.destroy', $student->stu_id) }}" method="POST"
                                        style="display:inline-block">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>

                                    </form> --}}

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    No Match Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="mt-3">
                    {{ $students->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
