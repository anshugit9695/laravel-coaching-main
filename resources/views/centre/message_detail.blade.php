@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header d-flex justify-content-between">

                <h4>Message Detail</h4>

                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    Back
                </a>

            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="fw-bold">Subject</label>

                    <div class="form-control">
                        {{ $message->subject }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Date</label>

                    <div class="form-control">
                        {{ \Carbon\Carbon::parse($message->time)->format('d-m-Y h:i A') }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Message</label>

                    <div class="border rounded p-3">
                        {!! $message->body !!}
                    </div>
                </div>

            </div>

        </div>

    </div>
@endsection
