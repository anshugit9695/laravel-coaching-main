@extends('admin.master')

@section('content')
    <div class="container mt-4">

        <h4 class="mb-3">Job Data</h4>

        <div class="card shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table align-middle mb-0">

                        <thead class="bg-light">
                            <tr>
                                <th>Job Title</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Education</th>
                                <th>Experience</th>
                                <th>Date of Birth</th>
                                <th>Present Salary</th>
                                <th>Expected Salary</th>
                                <th>Current Employer</th>
                                <th>Address</th>
                                <th>Resume</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($jobapplicatins as $job)
                                <tr>
                                    <td>{{ $job->job_title }}</td>
                                    <td>{{ $job->name }}</td>
                                    <td>{{ $job->email }}</td>
                                    <td>{{ $job->phone }}</td>
                                    <td>{{ $job->education }}</td>
                                    <td>{{ $job->experience }}</td>
                                    <td>{{ $job->dob }}</td>
                                    <td>{{ $job->present_salary }}</td>
                                    <td>{{ $job->expected_salary }}</td>
                                    <td>{{ $job->current_employer }}</td>
                                    <td>{{ $job->address }}</td>

                                    <td>
                                        @if ($job->resume)
                                            <a href="{{ asset('storage/' . $job->resume) }}" target="_blank"
                                                class="text-primary">Download</a>
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <td>
                                        {{-- <form action="{{ route('job.delete', $job->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </form> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center">No Data Found</td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

            <!-- PAGINATION -->
            <div class="card-footer d-flex justify-content-between align-items-center">
                <div>
                    Showing {{ $jobapplicatins->count() }} records
                </div>

                <div>
                    <!-- Agar pagination use karoge to -->
                    {{-- {{ $jobapplicatins->links() }} --}}
                </div>
            </div>

        </div>

    </div>
@endsection
