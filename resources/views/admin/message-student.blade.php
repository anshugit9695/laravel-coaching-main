@extends('admin.master')

@section('content')

<div class="container mt-3">

    <!-- HEADER -->
    <div class="bg-body-secondary p-3 mb-3 rounded shadow-sm d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="me-2 text-danger fs-5">
                <i class="bx bx-envelope"></i>
            </span>
            <h5 class="mb-0 text-danger fw-semibold">Sent Message</h5>
        </div>
        <div>
            <a href="{{ route('admin.message.create') }}" class="btn btn-success btn-sm">
                <i class="bx bx-plus-circle"></i> Create Message
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- FILTER SECTION -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form action="{{ route('admin.message.student') }}" method="GET">
                <div class="row align-items-end">

                    <!-- MESSAGE SEARCH -->
                    <div class="col-md-4 mb-2 mb-md-0">
                        <label class="fw-semibold mb-1" for="search">Message / Subject</label>
                        <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Keyword">
                    </div>

                    <!-- START DATE -->
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="fw-semibold mb-1" for="start_date">Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>

                    <!-- END DATE -->
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="fw-semibold mb-1" for="end_date">End Date</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>

                    <!-- SEARCH BUTTON -->
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Search</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- MESSAGE LIST -->
    <div class="card shadow-sm">
        <div class="card-body">

            <!-- INFO -->
            <div class="mb-3 text-muted small">
                (Showing <b>{{ $messages->firstItem() ?? 0 }}</b> – <b>{{ $messages->lastItem() ?? 0 }}</b> entries of <b>{{ $messages->total() }}</b> entries)
            </div>

            <!-- MESSAGES TABLE / LIST -->
            @forelse($messages as $message)
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                    <div>
                        <a href="{{ route('admin.message.detail', $message->id) }}" class="text-decoration-none text-dark hover-primary">
                            <strong>{{ $message->subject }}</strong> - {{ Str::limit(strip_tags($message->body), 100) }}
                        </a>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <small class="text-muted">{{ \Carbon\Carbon::parse($message->time)->format('Y-m-d H:i:s') }}</small>

                        <form action="{{ route('admin.message.delete', $message->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light btn-sm border">
                                <i class="bx bx-trash text-danger"></i>
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="text-center py-4">
                    <span class="text-muted">No messages found.</span>
                </div>
            @endforelse

            <!-- PAGINATION -->
            <div class="mt-4">
                {{ $messages->links() }}
            </div>

        </div>
    </div>

</div>

@endsection