@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3>Students</h3>
            </div>

            <div class="card-body">

                <form method="GET" action="{{ route('centre.instalments') }}">

                    <div class="row">

                        <div class="col-md-6">
                            <label>Search Here</label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search Name / Phone">
                        </div>

                        <div class="col-md-3">

                            <button type="submit" class="btn btn-success mt-4">

                                Search

                            </button>

                        </div>

                    </div>

                </form>

                <hr>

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

                        @forelse($students as $key => $student)
                            <tr>

                                <td>
                                    {{ $students->firstItem() + $key }}
                                </td>

                                <td>
                                    SKIIT{{ $student->stu_id }}
                                </td>

                                <td>
                                    REG{{ $student->stu_id }}
                                </td>

                                <td>

                                    @if ($student->status == 1)
                                        <i class="fa fa-check text-success"></i>
                                    @else
                                        <i class="fa fa-times text-danger"></i>
                                    @endif

                                </td>

                                <td>
                                    {{ $student->name }}
                                </td>

                                <td>
                                    {{ $student->courseData->course_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $student->mobile }}
                                </td>

                                <td>

                                    <a href="{{ route('centre.instalment.show', $student->stu_id) }}"
                                        class="btn btn-primary btn-sm" target="_blank">

                                        Instalment

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="text-center text-danger">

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
```
