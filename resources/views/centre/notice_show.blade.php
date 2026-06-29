@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>{{ $notice->description }}</h4>
            </div>

            <div class="card-body">

                {!! $notice->description2 !!}

                <hr>

                <small class="text-muted">
                    {{ $notice->timestamp }}
                </small>

            </div>

        </div>

    </div>
@endsection
