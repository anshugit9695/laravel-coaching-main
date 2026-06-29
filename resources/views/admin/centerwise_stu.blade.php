@extends('admin.master')

@section('content')
    <div class="row">

        <div class="col-xl-12">

            <!-- SEARCH -->
            <form method="GET">

                <div class="mb-3">

                    <label class="fw-bold">
                        Search Here !!
                    </label>

                    <div class="d-flex gap-2">

                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search Student Name">

                        <button class="btn btn-success">
                            Search
                        </button>

                    </div>

                </div>

            </form>

            <!-- TITLE -->
            <div class="d-flex justify-content-between align-items-center mb-2">

                <div>
                    <h3 class="fw-bold">
                        Students
                    </h3>
                </div>

                <button class="btn btn-warning text-white">
                    <i class="bx bx-export"></i>
                    Export
                </button>

            </div>

            <!-- TABLE -->
            <div class="card shadow-sm">

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table align-middle table-hover mb-0">

                            <thead class="bg-light">

                                <tr>
                                    <th>S.No.</th>
                                    <th>Roll</th>
                                    <th>Reg.</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Mobile</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($students as $key => $student)
                                    <tr>

                                        <!-- Serial -->
                                        <td>
                                            {{ $students->firstItem() + $key }}
                                        </td>

                                        <!-- Roll -->
                                        <td>
                                            {{ $student->roll ?? 'N/A' }}
                                        </td>

                                        <!-- Reg -->
                                        <td>
                                            {{ $student->reg ?? 'N/A' }}
                                        </td>

                                        <!-- Name -->
                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                <img src="{{ !empty($student->image) && file_exists(public_path($student->image)) ? asset($student->image) : 'https://via.placeholder.com/45' }}"
                                                    width="45" height="45" class="rounded border"
                                                    style="object-fit:cover;">

                                                <div>

                                                    <div class="fw-semibold">
                                                        {{ $student->name ?? 'N/A' }}
                                                    </div>

                                                </div>

                                            </div>

                                        </td>

                                        <!-- Course -->
                                        <td>
                                            {{ $student->courseData->course_name ?? 'N/A' }}
                                        </td>

                                        <!-- Mobile -->
                                        <td>
                                            {{ $student->mobile ?? 'N/A' }}
                                        </td>

                                        <!-- Status -->
                                        <td>

                                            @if ($student->status == 1)
                                                <span class="badge bg-success px-3 py-2">
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge bg-danger px-3 py-2">
                                                    Inactive
                                                </span>
                                            @endif

                                        </td>

                                        <!-- Action -->
                                        <td>

                                            <div class="d-flex gap-1 flex-wrap">

                                                <a href="#" class="btn btn-success btn-sm">
                                                    Fees
                                                </a>

                                                <a href="#" class="btn btn-warning btn-sm text-white">
                                                    <i class="bx bx-pencil"></i>
                                                </a>

                                                <a href="#" class="btn btn-danger btn-sm">
                                                    <i class="bx bx-trash"></i>
                                                </a>

                                                <a href="#" class="btn btn-warning btn-sm text-white">
                                                    Create Admitcard
                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="8" class="text-center text-danger py-4">

                                            No Students Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- PAGINATION -->
                <div class="card-footer d-flex justify-content-between align-items-center">

                    <div>

                        Showing
                        {{ $students->firstItem() ?? 0 }}
                        to
                        {{ $students->lastItem() ?? 0 }}
                        of
                        {{ $students->total() }}
                        results

                    </div>

                    <div>
                        {{ $students->links() }}
                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
