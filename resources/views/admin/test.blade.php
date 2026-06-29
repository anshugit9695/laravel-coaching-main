@extends('admin.master')

@section('content')
    <div class="row">
        <div class="col-xl-12">

            <div class="card">
                <div class="card-body">

                    <h4 class="mb-4">Add New</h4>

                    {{-- SUCCESS MESSAGE --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- ADD FORM --}}
                    <form method="POST" action="{{ route('admin.tests.store') }}">
                        @csrf

                        <div class="row">

                            <div class="col-md-3 mb-4">
                                <input type="text" name="test_name" value="{{ old('test_name') }}"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Exam Name">
                            </div>

                            <div class="col-md-3 mb-4">
                                <input type="text" name="paper_code" value="{{ old('paper_code') }}"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Paper Code">
                            </div>

                            <div class="col-md-3 mb-4">
                                <input type="number" name="minus" value="{{ old('minus') }}"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Minus Marking">
                            </div>

                            <div class="col-md-3 mb-4">
                                <input type="date" name="date" value="{{ old('date') }}"
                                    class="form-control border-0 border-bottom rounded-0">
                            </div>

                            <div class="col-md-3 mb-4">
                                <input type="time" name="time" value="{{ old('time') }}"
                                    class="form-control border-0 border-bottom rounded-0">
                            </div>

                            <div class="col-md-3 mb-4">
                                <input type="text" name="exam_hrs" value="{{ old('exam_hrs') }}"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Exam Hours">
                            </div>

                            <div class="col-md-3 mb-4">
                                <input type="text" name="semester" value="{{ old('semester') }}"
                                    class="form-control border-0 border-bottom rounded-0" placeholder="Semester">
                            </div>

                            <div class="col-md-3 d-flex align-items-end mb-4">
                                <button class="btn btn-primary">
                                    Add
                                </button>
                            </div>

                        </div>
                    </form>

                    <hr>

                    {{-- SEARCH FORM --}}
                    <form method="GET" action="{{ route('admin.tests') }}">
                        <div class="row mb-4">

                            <div class="col-md-3">
                                <label>Test Name</label>
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="Search Test Name">
                            </div>

                            <div class="col-md-3">
                                <label>Start Date</label>
                                <input type="date" name="start_date" value="{{ request('start_date') }}"
                                    class="form-control">
                            </div>

                            <div class="col-md-3">
                                <label>End Date</label>
                                <input type="date" name="end_date" value="{{ request('end_date') }}"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <button class="btn btn-success w-50">Search</button>
                            </div>

                        </div>
                    </form>

                    {{-- TABLE --}}
                    <div class="table-responsive">
                        <table class="table align-middle">

                            <thead class="bg-light">
                                <tr>
                                    <th>S.No.</th>
                                    <th>Status</th>
                                    <th>Test Name</th>
                                    <th>No. of Qs.</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($tests as $test)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            @if ($test->status == 0)
                                                🔴
                                            @else
                                                🟢
                                            @endif
                                        </td>

                                        <td>{{ $test->test_name }}</td>

                                        <td>
                                            {{ $test->question_ids ? count(explode(',', $test->question_ids)) : 0 }}
                                        </td>

                                        <td>{{ $test->date }}</td>

                                        <td>
                                            <a href="{{ route('admin.tests.show', $test->test_id) }}"
                                                class="btn btn-primary btn-sm">View</a>

                                            <a href="{{ route('admin.tests.delete', $test->test_id) }}"
                                                onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center fw-bold py-4">
                                            No Match Found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="mt-3">
                        {{ $tests->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
