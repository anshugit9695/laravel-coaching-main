@extends('admin.master')

@section('content')
<div class="container mt-3">

    <!-- BREADCRUMB -->
    <div class="bg-body-secondary p-2 mb-3 rounded d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-primary">Home</a>
            <span class="mx-2">></span>
            <a href="{{ route('admin.message.student') }}" class="text-decoration-none text-primary">Sent Messages</a>
            <span class="mx-2">></span>
            <span class="text-primary fw-semibold">Message Detail</span>
        </div>
        <div>
            <a href="{{ route('admin.message.student') }}" class="btn btn-secondary btn-sm">
                Back to List
            </a>
        </div>
    </div>

    <!-- CARD -->
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-semibold">Message Detail</h5>
            <small class="text-muted">Sent at: {{ \Carbon\Carbon::parse($message->time)->format('d-M-Y h:i A') }}</small>
        </div>

        <div class="card-body">
            <!-- SUBJECT -->
            <div class="mb-3">
                <label class="fw-bold text-muted small uppercase">Subject</label>
                <div class="fs-5 fw-semibold">
                    {{ $message->subject }}
                </div>
            </div>

            <hr>

            <!-- TARGET DETAILS -->
            <div class="row mb-4">
                <!-- TARGET CENTRES -->
                <div class="col-md-6 mb-3">
                    <label class="fw-bold text-muted small uppercase mb-1">Target Centers</label>
                    <div class="border rounded p-3 bg-body-secondary" style="max-height: 150px; overflow-y: auto;">
                        @forelse($targetedCentres as $centre)
                            <span class="badge bg-primary me-2 mb-2 p-2 fs-6">{{ $centre->name }}</span>
                        @empty
                            <span class="text-muted small">No target centers selected.</span>
                        @endforelse
                    </div>
                </div>

                <!-- TARGET STUDENTS -->
                <div class="col-md-6 mb-3">
                    <label class="fw-bold text-muted small uppercase mb-1">Target Students</label>
                    <div class="border rounded p-3 bg-body-secondary" style="max-height: 150px; overflow-y: auto;">
                        @forelse($targetedStudents as $student)
                            <span class="badge bg-success me-2 mb-2 p-2 fs-6">{{ $student->name }} ({{ $prifix . $student->stu_id }})</span>
                        @empty
                            <span class="text-muted small">No target students selected.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <hr>

            <!-- MESSAGE BODY -->
            <div class="mb-3">
                <label class="fw-bold text-muted small uppercase mb-2">Message Body</label>
                <div class="border rounded p-4 bg-body-secondary shadow-inner" style="min-height: 200px;">
                    {!! $message->body !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
