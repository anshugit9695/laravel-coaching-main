@extends('admin.master')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Student Details</h4>
                    <a href="{{ route('admin.students') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 text-center ">
                            @php
                                $image = public_path($student->image);
                            @endphp

                            @if(!empty($student->image) && file_exists($image))
                                <img src="{{ asset($student->image) }}" alt="Student Image" class="img-fluid rounded"
                                    style="width: 100%; height:auto; object-fit: cover;">
                            @else
                                <img src="{{ asset('admin/assets/images/users/avatar-1.jpg') }}" alt="Dummy Image"
                                    class="img-fluid rounded" style="width: 100%; height:auto; object-fit: cover;">
                            @endif
                        </div>

                        <div class="col-md-6 text-center ">
                            @php
                                $image = public_path($student->image);
                            @endphp

                            @if(!empty($student->image) && file_exists($image))
                                <img src="{{ asset($student->image) }}" alt="Student Image" class="img-fluid rounded"
                                    style="width: 100%; height:auto; object-fit: cover;">
                            @else
                                <img src="{{ asset('admin/assets/images/users/avatar-10.jpg') }}" alt="Dummy Image"
                                    class="img-fluid rounded" style="width: 100%; height:auto; object-fit: cover;">
                            @endif
                        </div>

                        {{-- <div class="col-md-8">
                            <h5 class="fw-bold">{{ $student->name }}</h5>
                            <p class="mb-2"><strong>Mobile:</strong> {{ $student->mobile ?? 'N/A' }}</p>
                            <p class="mb-2"><strong>Email:</strong> {{ $student->email ?? 'N/A' }}</p>
                            <p class="mb-2"><strong>Course:</strong> {{ $student->course ?? 'N/A' }}</p>
                            <p class="mb-2"><strong>Centre:</strong> {{ $student->uid ?? 'N/A' }}</p>
                            <p class="mb-2"><strong>Address:</strong> {{ $student->address ?? 'N/A' }}</p>
                            <p class="mb-2"><strong>Aadhaar:</strong> {{ $student->aadhar_no ?? 'N/A' }}</p>
                            <p class="mb-0"><strong>Guardian:</strong> {{ $student->guardian_name ?? 'N/A' }}</p>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection