@extends('student.master')

@section('content')
<div class="main-content-wrap">
    <div class="wg-box" style="background-color: #fff; border: 1px solid #e5e5e5; padding: 30px;">
        
        <div class="flex items-center justify-between mb-20">
            <h3 class="text-danger"><i class="icon-file-text"></i> Message / Notice</h3>
        </div>

        <form method="GET" action="{{ url('/student/notice') }}" class="row g-3 mb-5 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold">Message Keyword</label>
                <input type="text" name="search" class="form-control" value="{{ $request->search ?? '' }}" placeholder="Keyword">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ $request->start_date ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ $request->end_date ?? '' }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-success">Search</button>
            </div>
        </form>

        <div class="mb-3">
            <p class="text-muted">
                Showing <b>{{ $notices->firstItem() ?? 0 }} - {{ $notices->lastItem() ?? 0 }}</b> entries of <b>{{ $notices->total() }}</b> entries
            </p>
        </div>

        <div class="table-responsive">
            <table class="table">
                <tbody>
                    @forelse($notices as $notice)
                    <tr>
                        <td>
                            <a href="{{ url('/student/notice/' . $notice->id) }}" style="color:black; text-decoration: none;">
                                <b>{{ $notice->description }}</b> - {{ Str::limit(strip_tags($notice->description2), 130) }}
                            </a>
                        </td>
                        <td style="text-align:right;">{{ $notice->timestamp }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2"><h4 align="left">No Match Found</h4></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $notices->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
