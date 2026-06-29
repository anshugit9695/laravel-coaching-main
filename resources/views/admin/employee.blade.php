@extends('admin.master')

@section('content')

    <div class="container-fluid mt-4">

        {{-- HEADER --}}
        <div class="bg-light p-3 mb-4 rounded shadow-sm">
            <h5 class="text-danger mb-0">
                <i class="fa fa-user me-2"></i> Add Employee
            </h5>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ADD FORM --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <form action="{{ route('admin.employee.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="row g-3">

                        <div class="col-md-2">
                            <label class="form-label">Joining Date</label>
                            <input type="date" name="joining_date" class="form-control" value="{{ old('joining_date') }}"
                                required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Roll</label>

                            <select name="roll_id" class="form-select" required>

                                <option value="">Select Roll</option>

                                @foreach ($rolls as $role)
                                    <option value="{{ $role->id }}">
                                        {{ $role->roll }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Name</label>

                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Gender</label>

                            <select name="gender" class="form-select" required>

                                <option value="1">Male</option>
                                <option value="2">Female</option>
                                <option value="3">Other</option>

                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Mother's Name</label>

                            <input type="text" name="mother" class="form-control" value="{{ old('mother') }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Father's Name</label>

                            <input type="text" name="father" class="form-control" value="{{ old('father') }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Email</label>

                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Date of Birth</label>

                            <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Address</label>

                            <input type="text" name="address" class="form-control" value="{{ old('address') }}"
                                required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Image</label>

                            <input type="file" name="image" class="form-control" accept="image/*">

                            <small class="text-muted">
                                Image should be jpeg/png and less than 1MB.
                            </small>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Mobile No.</label>

                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Qualification</label>

                            <input type="text" name="qualification" class="form-control"
                                value="{{ old('qualification') }}" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">ID Proof</label>

                            <select name="id_proof" class="form-select" required>

                                <option value="1">Aadhar Card</option>
                                <option value="2">PAN Card</option>
                                <option value="3">Voter ID</option>
                                <option value="4">DL</option>
                                <option value="5">Others</option>

                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">ID Number</label>

                            <input type="text" name="id_number" class="form-control" value="{{ old('id_number') }}"
                                required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Post</label>

                            <input type="text" name="post" class="form-control" value="{{ old('post') }}"
                                required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Salary</label>

                            <input type="text" name="salary" class="form-control" value="{{ old('salary') }}"
                                required>
                        </div>

                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">

                            <i class="fa fa-plus"></i> Add Employee
                        </button>
                    </div>

                </form>

            </div>
        </div>

        {{-- SEARCH --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <form method="GET" action="{{ route('admin.employee.index') }}">

                    <div class="row">

                        <div class="col-md-10">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search Name / Mobile / Email / Address" value="{{ request('search') }}">
                        </div>

                        <div class="col-md-2">
                            <button class="btn btn-success w-100">
                                Search
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

        {{-- STAFF TABLE --}}
        <div class="card shadow-sm">

            <div class="card-header bg-light">
                <h5 class="mb-0">Staff List</h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Qualification</th>
                                <th>Mobile</th>
                                <th>Post</th>
                                <th>Salary</th>
                                <th width="280">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($staffs as $key => $staff)
                                <tr>

                                    <td>
                                        {{ $staffs->firstItem() + $key }}
                                    </td>

                                    <td>

                                        <div class="d-flex align-items-center">

                                            @if ($staff->image)
                                                <img src="{{ asset($staff->image) }}" width="45" height="45"
                                                    class="rounded me-2">
                                            @endif

                                            <div>
                                                {{ $staff->name }}
                                            </div>

                                        </div>

                                    </td>

                                    <td>{{ $staff->qualification }}</td>

                                    <td>{{ $staff->phone }}</td>

                                    <td>{{ $staff->post }}</td>

                                    <td>₹ {{ $staff->salary }}</td>

                                    <td>

                                        <a href="{{ route('admin.employee.idcard', $staff->id) }}"
                                            class="btn btn-info btn-sm text-white mb-1">
                                            ID Card
                                        </a>

                                        <a href="{{ route('admin.employee.report', $staff->id) }}"
                                            class="btn btn-warning btn-sm text-white mb-1">
                                            Report
                                        </a>

                                        <a href="{{ route('admin.employee.salary', $staff->id) }}"
                                            class="btn btn-success btn-sm mb-1">
                                            Salary
                                        </a>

                                        <a href="{{ route('admin.employee.edit', $staff->id) }}"
                                            class="btn btn-primary btn-sm mb-1">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.employee.delete', $staff->id) }}" method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm mb-1"
                                                onclick="return confirm('Are you sure?')">

                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center text-danger">
                                        No Staff Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="card-footer">
                {{ $staffs->links() }}
            </div>

        </div>

    </div>

@endsection
