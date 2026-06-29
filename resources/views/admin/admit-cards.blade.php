@extends('admin.master')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Admit Cards for {{ $student->name }}</h4>
                    <a href="{{ route('admin.students') }}" class="btn btn-secondary btn-sm">Back</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('admin.students.admit-cards.store', ['student' => $student->stu_id]) }}">
                        @csrf
                        <input type="hidden" name="stu_id" value="{{ $student->stu_id }}">

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Select Exam</label>
                                <div class="border rounded p-3">
                                    @forelse($exams as $exam)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="exam_id[]" value="{{ $exam->id }}" id="exam_{{ $exam->id }}">
                                            <label class="form-check-label" for="exam_{{ $exam->id }}">{{ $exam->name }}</label>
                                        </div>
                                    @empty
                                        <div class="text-muted">No exams available yet.</div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Examination Centre</label>
                                <input type="text" name="exam_add" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Center Code</label>
                                <input type="text" name="center_code" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Session</label>
                                <input type="text" name="session" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date</label>
                                <input type="date" name="date" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Time</label>
                                <input type="time" name="time" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <button class="btn btn-primary" type="submit">Add</button>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <h5 class="mt-4">Existing Admit Cards</h5>
                    <table class="table table-bordered mt-3">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Center Code</th>
                            <th>Session</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($admitCards as $index => $admitCard)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $admitCard->center_code }}</td>
                                <td>{{ $admitCard->session }}</td>
                                <td>
                                    <a href="{{ route('admin.students.admit-cards.print', ['student' => $student->stu_id, 'admitCard' => $admitCard->id]) }}" class="btn btn-success btn-sm" target="_blank">Print</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-danger">No admit cards found.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
