@extends('student.master')

@section('content')
<div class="main-content-wrap">
    <div class="page-header mb-4">
        <h3 class="text-danger"><i class="icon-file-text"></i> Notice Details</h3>
    </div>

    <div class="wg-box">
        <div class="mb-4">
            <a href="{{ url('/student/notice') }}" class="btn btn-secondary btn-sm"><i class="icon-arrow-left"></i> Back to Notices</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-light border-bottom">
                <h4 class="mb-0"><b>{{ $notice->description }}</b></h4>
            </div>
            <div class="card-body">
                <div class="notice-content" style="min-height: 150px;">
                    {!! $notice->description2 !!}
                </div>
                
                <hr>
                
                <div class="text-muted text-end">
                    <small><b>Posted on:</b> {{ $notice->timestamp }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
