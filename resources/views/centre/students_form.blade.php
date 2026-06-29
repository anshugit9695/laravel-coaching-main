@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="row">

            <div class="col-xl-12">

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white">

                        <h4 class="card-title text-primary fw-bold mb-0">
                            Student Registration Form
                        </h4>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('centre.students.store') }}" method="POST" enctype="multipart/form-data">

                            @csrf

                            <input type="hidden" name="types" value="2">

                            <div class="row">

                                <!-- LEFT SECTION -->
                                <div class="col-lg-9">

                                    <!-- PERSONAL DETAILS -->
                                    <div class="border rounded p-3 mb-4">

                                        <h5 class="text-danger mb-4">
                                            Personal Details
                                        </h5>

                                        <div class="row">

                                            <!-- NAME -->
                                            <div class="col-md-12 mb-3">

                                                <label class="form-label">
                                                    Name
                                                </label>

                                                <input type="text" name="name" class="form-control" required>

                                            </div>

                                            <!-- ID PROOF -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    ID Proof
                                                </label>

                                                <select name="id_proof" class="form-select" required>

                                                    <option value="1">
                                                        Aadhaar Card
                                                    </option>

                                                    <option value="2">
                                                        PAN Card
                                                    </option>

                                                    <option value="3">
                                                        Voter ID
                                                    </option>

                                                    <option value="4">
                                                        Driving License
                                                    </option>

                                                    <option value="5">
                                                        Others
                                                    </option>

                                                </select>

                                            </div>

                                            <!-- ID NUMBER -->
                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">
                                                    Aadhaar No.
                                                </label>

                                                <input type="text" name="id_number" class="form-control" required>

                                            </div>

                                            <!-- DOB -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    Date Of Birth
                                                </label>

                                                <input type="date" name="dob" class="form-control" required>

                                            </div>

                                            <!-- GUARDIAN TYPE -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    Guardian Type
                                                </label>

                                                <select name="guardian_type" class="form-select" required>

                                                    <option value="1">
                                                        Father
                                                    </option>

                                                    <option value="2">
                                                        Husband
                                                    </option>

                                                </select>

                                            </div>

                                            <!-- GUARDIAN -->
                                            <div class="col-md-9 mb-3">

                                                <label class="form-label">
                                                    Guardian Name
                                                </label>

                                                <input type="text" name="guardian" class="form-control" required>

                                            </div>

                                            <!-- FATHER -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Father's Name
                                                </label>

                                                <input type="text" name="father" class="form-control">

                                            </div>

                                            <!-- MOTHER -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Mother's Name
                                                </label>

                                                <input type="text" name="mother" class="form-control" required>

                                            </div>

                                            <!-- EMAIL -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Email
                                                </label>

                                                <input type="email" name="email" class="form-control" required>

                                            </div>

                                            <!-- COURSE DURATION -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Course Duration
                                                </label>

                                                <input type="text" name="course_start_date" class="form-control">

                                            </div>

                                            <!-- GENDER -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    Gender
                                                </label>

                                                <select name="gender" class="form-select" required>

                                                    <option value="1">
                                                        Male
                                                    </option>

                                                    <option value="2">
                                                        Female
                                                    </option>

                                                    <option value="3">
                                                        Other
                                                    </option>

                                                </select>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- COMMUNICATION DETAILS -->
                                    <div class="border rounded p-3 mb-4">

                                        <h5 class="text-danger mb-4">
                                            Communication Details
                                        </h5>

                                        <div class="row">

                                            <!-- ADDRESS -->
                                            <div class="col-md-8 mb-3">

                                                <label class="form-label">
                                                    Address
                                                </label>

                                                <input type="text" name="address" class="form-control" required>

                                            </div>

                                            <!-- MOBILE -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Mobile No.
                                                </label>

                                                <input type="text" name="mobile" class="form-control" required>

                                            </div>

                                            <!-- GUARDIAN MOBILE -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Guardian Mobile No.
                                                </label>

                                                <input type="text" name="guardianmobile" class="form-control" required>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- EDUCATION DETAILS -->
                                    <div class="border rounded p-3 mb-4">

                                        <h5 class="text-danger mb-4">
                                            Education Details
                                        </h5>

                                        <div class="row">

                                            <!-- QUALIFICATION -->
                                            <div class="col-md-8 mb-3">

                                                <label class="form-label">
                                                    Qualification
                                                </label>

                                                <input type="text" name="qualification" class="form-control" required>

                                            </div>

                                            <!-- SESSION -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Session
                                                </label>

                                                <input type="text" name="session_year" class="form-control">

                                            </div>

                                        </div>

                                    </div>

                                    <!-- REGISTRATION DETAILS -->
                                    <div class="border rounded p-3">

                                        <h5 class="text-danger mb-4">
                                            Registration Details
                                        </h5>

                                        <div class="row">

                                            <!-- COURSE -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    Course Name
                                                </label>

                                                <select name="course" id="course" class="form-select" required>

                                                    <option value="">
                                                        Select Course
                                                    </option>

                                                    @foreach ($courses as $course)
                                                        <option value="{{ $course->course_id }}">

                                                            {{ $course->course_name }}
                                                            ({{ $course->new_fees }} Rs.)
                                                        </option>
                                                    @endforeach

                                                </select>

                                            </div>

                                            <!-- INSTALLMENT -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    Installment
                                                </label>

                                                <select name="instalment" class="form-select" required>

                                                    @for ($i = 1; $i <= 24; $i++)
                                                        <option value="{{ $i }}">
                                                            {{ $i }}
                                                        </option>
                                                    @endfor

                                                </select>

                                            </div>

                                            <!-- DISCOUNT -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    Discount
                                                </label>

                                                <input type="number" name="discount" value="0"
                                                    class="form-control">

                                            </div>

                                            <!-- BATCH -->
                                            <div class="col-md-3 mb-3">

                                                <label class="form-label">
                                                    Batch
                                                </label>

                                                <select name="batch_id" class="form-select" required>

                                                    <option value="">
                                                        Select Batch
                                                    </option>

                                                    @foreach ($batches as $batch)
                                                        <option value="{{ $batch->batch_id }}">

                                                            {{ $batch->batch_name }}

                                                        </option>
                                                    @endforeach

                                                </select>

                                            </div>

                                            <!-- RESULT TYPE -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Result Type
                                                </label>

                                                <select name="res_type" class="form-select" required>

                                                    <option value="Certificate">
                                                        Certificate
                                                    </option>

                                                    <option value="Diploma">
                                                        Diploma
                                                    </option>

                                                </select>

                                            </div>

                                            <!-- JOINING DATE -->
                                            <div class="col-md-4 mb-3">

                                                <label class="form-label">
                                                    Joining Date
                                                </label>

                                                <input type="date" name="joining_date" class="form-control" required>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- DOCUMENTS -->
                                    <div class="border rounded p-3 mt-4">

                                        <h5 class="text-danger mb-4">
                                            Upload Documents
                                        </h5>

                                        <div class="row">

                                            <!-- ID PROOF -->
                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">
                                                    Upload ID
                                                </label>

                                                <input type="file" name="id_pic" class="form-control"
                                                    accept="image/*">

                                            </div>

                                            <!-- EDUCATION PROOF -->
                                            <div class="col-md-6 mb-3">

                                                <label class="form-label">
                                                    Educational Proof
                                                </label>

                                                <input type="file" name="eduproof" class="form-control"
                                                    accept="image/*">

                                            </div>

                                            <!-- REMARK -->
                                            <div class="col-md-12 mb-3">

                                                <label class="form-label">
                                                    Remark
                                                </label>

                                                <textarea name="remark" rows="3" class="form-control"></textarea>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- RIGHT IMAGE -->
                                <div class="col-lg-3">

                                    <div class="card shadow-sm border">

                                        <div class="card-body text-center">

                                            <label class="form-label fw-bold">
                                                Student Image
                                            </label>

                                            <div class="border rounded mb-3 d-flex align-items-center justify-content-center"
                                                style="height:220px; overflow:hidden;">

                                                <img id="previewImage"
                                                    src="https://via.placeholder.com/180x220?text=Preview"
                                                    class="img-fluid" style="max-height:100%;">

                                            </div>

                                            <input type="file" name="image" id="imageInput" class="form-control"
                                                accept="image/*">

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- SUBMIT -->
                            <div class="text-end mt-4">

                                <button type="submit" class="btn btn-success px-5">

                                    Save Student

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- IMAGE PREVIEW -->
    <script>
        document.getElementById('imageInput').addEventListener('change', function(event) {

            const reader = new FileReader();

            reader.onload = function() {

                document.getElementById('previewImage').src = reader.result;

            }

            reader.readAsDataURL(event.target.files[0]);

        });
    </script>
@endsection
