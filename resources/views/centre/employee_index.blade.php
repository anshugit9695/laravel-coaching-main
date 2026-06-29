@extends('centre.master')

@section('content')
    <div class="container-fluid">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">

            <div class="card-header">
                <h3>Add Employee</h3>
            </div>

            <div class="card-body">

                {{-- Add Employee Form --}}
                <form action="{{ route('centre.employee.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <div class="col-md-2 mb-3">
                            <label>Joining Date</label>
                            <input type="date" name="joining_date" class="form-control" value="{{ old('joining_date') }}"
                                required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Role</label>
                            <select name="roll_id" class="form-control" required>
                                <option value="">Select Role</option>

                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('roll_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->roll }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Gender</label>

                            <select name="gender" class="form-control" required>
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                                <option value="3">Other</option>
                            </select>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Mother's Name</label>
                            <input type="text" name="mother" class="form-control" value="{{ old('mother') }}" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Father's Name</label>
                            <input type="text" name="father" class="form-control" value="{{ old('father') }}" required>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-2 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}"
                                required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Image</label>

                            <input type="file" name="image" class="form-control" accept="image/*">

                            <small class="text-muted">
                                Image should be jpeg/png and less than 1 MB.
                            </small>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-2 mb-3">
                            <label>Mobile No.</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Qualification</label>
                            <input type="text" name="qualification" class="form-control"
                                value="{{ old('qualification') }}" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>ID Proof</label>

                            <select name="id_proof" class="form-control" required>
                                <option value="1">Aadhar Card</option>
                                <option value="2">PAN Card</option>
                                <option value="3">Voter ID</option>
                                <option value="4">Driving License</option>
                                <option value="5">Others</option>
                            </select>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>ID Number</label>
                            <input type="text" name="id_number" class="form-control" value="{{ old('id_number') }}"
                                required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Post</label>
                            <input type="text" name="post" class="form-control" value="{{ old('post') }}" required>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Salary</label>
                            <input type="number" name="salary" class="form-control" value="{{ old('salary') }}" required>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success">
                        Add Employee
                    </button>

                </form>

                <hr>

                {{-- Search Form --}}
                <h4>Search Employee</h4>

                <form method="GET" action="{{ route('centre.employee.index') }}">

                    <div class="row">

                        <div class="col-md-6">
                            <input type="text" name="search" class="form-control"
                                placeholder="Name / Mobile / Email / Father Name" value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">
                                Search
                            </button>
                        </div>

                    </div>

                </form>

                <hr>

                <h4>Employees List</h4>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>

                            <tr>
                                <th>S.No.</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Qualification</th>
                                <th>Mobile</th>
                                <th>Post</th>
                                <th width="280">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($employees as $key => $staff)
                                <tr>

                                    <td>{{ $employees->firstItem() + $key }}</td>

                                    <td>{{ $staff->id }}</td>

                                    <td>

                                        @if ($staff->image)
                                            <img src="{{ asset('storage/' . $staff->image) }}" width="45"
                                                height="45" class="rounded mb-1">
                                            <br>
                                        @endif

                                        {{ $staff->name }}

                                    </td>

                                    <td>{{ $staff->qualification }}</td>

                                    <td>{{ $staff->phone }}</td>

                                    <td>{{ $staff->post }}</td>

                                    <td>

                                         <a href="{{ route('centre.employee.delete', $staff->id) }}"
                                             class="btn btn-danger btn-sm"
                                             onclick="return confirm('Delete Employee?')">
                                             Delete
                                         </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center">
                                        No Employee Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $employees->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
