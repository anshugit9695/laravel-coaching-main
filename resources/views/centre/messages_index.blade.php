@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3>Messages</h3>
            </div>

            <div class="card-body">

                <form method="GET">

                    <div class="row">

                        <div class="col-md-3">
                            <label>Message</label>

                            <input type="text" name="search" class="form-control" placeholder="Keyword"
                                value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <label>Start Date</label>

                            <input type="date" name="start_date" class="form-control"
                                value="{{ request('start_date') }}">
                        </div>

                        <div class="col-md-3">
                            <label>End Date</label>

                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success mt-4">
                                Search
                            </button>
                        </div>

                    </div>

                </form>

                <hr>

                <table class="table table-bordered">

                    <tbody>

                        @forelse($messages as $message)
                            <tr>

                                <td>

                                    <a href="{{ route('centre.message.detail', $message->id) }}"
                                        class="text-dark text-decoration-none">

                                        <strong>
                                            {{ $message->subject }}
                                        </strong>

                                        -

                                        {{ \Illuminate\Support\Str::limit(strip_tags($message->body), 130) }}

                                    </a>

                                </td>

                                <td width="180" class="text-end">

                                    {{ \Carbon\Carbon::parse($message->time)->format('d-m-Y') }}

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="2" class="text-center">
                                    No Messages Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="mt-3">
                    {{ $messages->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
