@extends('centre.master')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <h4 class="card-title mb-0 text-white"><i class="fa fa-envelope"></i> Admit Cards for {{ $student->name }}</h4>
                    <a href="{{ route('centre.students') }}" class="btn btn-light btn-sm text-primary fw-bold">
                        <i class="fa fa-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('centre.students.admit-cards.store', ['student' => $student->stu_id]) }}">
                        @csrf
                        <input type="hidden" name="stu_id" value="{{ $student->stu_id }}">

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Select Exam</label>
                                <div class="border rounded p-3 bg-light" style="max-height: 180px; overflow-y: auto;">
                                    @forelse($exams as $exam)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="exam_id[]" value="{{ $exam->id }}" id="exam_{{ $exam->id }}">
                                            <label class="form-check-label text-dark" for="exam_{{ $exam->id }}">{{ $exam->name }}</label>
                                        </div>
                                    @empty
                                        <div class="text-muted">No exams available yet.</div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Examination Centre</label>
                                <input type="text" name="exam_add" class="form-control" required placeholder="Enter Examination Centre Address">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Center Code</label>
                                <input type="text" name="center_code" class="form-control" required placeholder="e.g. SKIITM01">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Session</label>
                                <input type="text" name="session" class="form-control" required placeholder="e.g. 2025-2026">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Date</label>
                                <input type="date" name="date" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Time</label>
                                <input type="time" name="time" class="form-control" required>
                            </div>
                            <div class="col-md-12 text-end mt-3">
                                <button class="btn btn-success btn-sm px-4" type="submit">
                                    <i class="fa fa-plus"></i> Generate Admit Card
                                </button>
                            </div>
                        </div>
                    </form>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3"><i class="fa fa-list"></i> Existing Admit Cards</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-dark">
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
                                        <a href="{{ route('centre.students.admit-cards.print', ['student' => $student->stu_id, 'admitCard' => $admitCard->id]) }}" class="btn btn-success btn-sm" target="_blank">
                                            <i class="fa fa-print"></i> Print
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-danger py-3">No admit cards found for this student.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
