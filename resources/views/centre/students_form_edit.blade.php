@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h4>Update Student</h4>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('centre.students.update', $student->stu_id) }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-9">

                            <div class="row">

                                <div class="col-md-12 mb-3">
                                    <label>Name</label>

                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $student->name) }}" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>ID Proof</label>

                                    <select name="id_proof" class="form-select">

                                        <option value="1" {{ $student->id_proof == 1 ? 'selected' : '' }}>
                                            Aadhar Card
                                        </option>

                                        <option value="2" {{ $student->id_proof == 2 ? 'selected' : '' }}>
                                            PAN Card
                                        </option>

                                        <option value="3" {{ $student->id_proof == 3 ? 'selected' : '' }}>
                                            Voter ID
                                        </option>

                                        <option value="4" {{ $student->id_proof == 4 ? 'selected' : '' }}>
                                            Driving Licence
                                        </option>

                                        <option value="5" {{ $student->id_proof == 5 ? 'selected' : '' }}>
                                            Others
                                        </option>

                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>ID Number</label>

                                    <input type="text" name="id_number" class="form-control"
                                        value="{{ old('id_number', $student->id_number) }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Date Of Birth</label>

                                    <input type="date" name="dob" class="form-control" value="{{ $student->dob }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Guardian Type</label>

                                    <select name="guardian_type" class="form-select">

                                        <option value="1" {{ $student->guardian_type == 1 ? 'selected' : '' }}>
                                            Father
                                        </option>

                                        <option value="2" {{ $student->guardian_type == 2 ? 'selected' : '' }}>
                                            Husband
                                        </option>

                                    </select>
                                </div>

                                <div class="col-md-9 mb-3">
                                    <label>Guardian Name</label>

                                    <input type="text" name="guardian" class="form-control"
                                        value="{{ old('guardian', $student->guardian) }}">
                                </div>

                                <div class="col-md-9 mb-3">
                                    <label>Mother Name</label>

                                    <input type="text" name="mother" class="form-control"
                                        value="{{ old('mother', $student->mother) }}">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label>Gender</label>

                                    <select name="gender" class="form-select">

                                        <option value="1" {{ $student->gender == 1 ? 'selected' : '' }}>
                                            Male
                                        </option>

                                        <option value="2" {{ $student->gender == 2 ? 'selected' : '' }}>
                                            Female
                                        </option>

                                        <option value="3" {{ $student->gender == 3 ? 'selected' : '' }}>
                                            Other
                                        </option>

                                    </select>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-3">

                            <div class="border p-2 text-center">

                                @if ($student->image)
                                    <img src="{{ asset('storage/' . $student->image) }}" class="img-fluid"
                                        style="height:150px;">
                                @endif

                            </div>

                            <input type="file" name="image" class="form-control mt-2">

                        </div>

                    </div>

                    <hr>
                    <h5 class="text-danger">
                        Communication Details
                    </h5>

                    <div class="row">

                        <div class="col-md-8 mb-3">
                            <label>Address</label>

                            <input type="text" name="address" class="form-control"
                                value="{{ old('address', $student->address) }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Mobile No.</label>

                            <input type="text" name="mobile" class="form-control"
                                value="{{ old('mobile', $student->mobile) }}" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Guardian Mobile No.</label>

                            <input type="text" name="guardianmobile" class="form-control"
                                value="{{ old('guardianmobile', $student->guardianmobile) }}">
                        </div>

                    </div>

                    <hr>

                    <h5 class="text-danger">
                        Education Details
                    </h5>

                    <div class="row">

                        <div class="col-md-8 mb-3">
                            <label>Qualification</label>

                            <input type="text" name="qualification" class="form-control"
                                value="{{ old('qualification', $student->qualification) }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Session</label>

                            <input type="text" name="session_year" class="form-control"
                                value="{{ old('session_year', $student->session) }}">
                        </div>

                    </div>

                    <hr>
                    <h5 class="text-danger">
                        Registration Details
                    </h5>

                    <div class="row">

                        <div class="col-md-2 mb-3">
                            <label>Roll No.</label>

                            <input type="text" readonly class="form-control" value="SKI{{ $student->stu_id }}">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Registration No.</label>

                            <input type="text" readonly class="form-control" value="REG{{ $student->stu_id }}">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Joining Date</label>

                            <input type="date" name="joining_date" class="form-control"
                                value="{{ $student->joining_date }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Issue Date</label>

                            <input type="date" name="issue" class="form-control" value="{{ $student->issue }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Course Duration</label>

                            <input type="text" name="course_start_date" class="form-control"
                                value="{{ $student->course_start_date }}">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Course Fees</label>

                            <input type="text" name="fees" class="form-control" value="{{ $student->fees }}">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label>Discount</label>

                            <input type="text" name="discount" class="form-control"
                                value="{{ $student->discount }}">
                        </div>

                        {{-- Course Name --}}
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Course Name</label>
                            <select name="course" class="form-control">
                                <option value="">Select Course</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        {{ old('course', $student->course) == $course->id ? 'selected' : '' }}>
                                        {{ $course->course_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label">Batch</label>
                            <select name="batch_id" class="form-control">
                                <option value="">Select Batch</option>
                                @foreach ($batches as $batch)
                                    <option value="{{ $batch->batch_id }}"
                                        {{ old('batch_id', $student->batch_id) == $batch->batch_id ? 'selected' : '' }}>
                                        {{ $batch->batch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Result Type --}}
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Result Type</label>
                            <select name="res_type" class="form-control">
                                <option value="">Select Type</option>
                                <option value="Certificate" {{ $student->res_type == 'Certificate' ? 'selected' : '' }}>
                                    Certificate
                                </option>
                                <option value="Diploma" {{ $student->res_type == 'Diploma' ? 'selected' : '' }}>
                                    Diploma
                                </option>
                            </select>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $student->email) }}">
                        </div>

                        {{-- Subject --}}
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control"
                                value="{{ old('subject', $student->subject) }}">
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-success">
                                    Update Student
                                </button>
                            </div>
                        </div>
                </form>

            </div>
        </div>
    </div>
@endsection
