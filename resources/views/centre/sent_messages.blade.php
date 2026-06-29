@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Sent Messages</h4>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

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

                                <td width="80%">

                                    {{ $message->student->name ?? 'Student Not Found' }}

                                    -

                                    <a href="{{ route('centre.message.detail', $message->id) }}"
                                        class="text-dark text-decoration-none">

                                        <strong>
                                            {{ $message->subject }}
                                        </strong>

                                        -

                                        {{ \Illuminate\Support\Str::limit(strip_tags($message->body), 130) }}

                                    </a>

                                </td>

                                <td class="text-end">

                                    {{ \Carbon\Carbon::parse($message->time)->format('d-m-Y') }}

                                    <form action="{{ route('centre.sent.messages.delete', $message->id) }}" method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this message?')">

                                            <iconify-icon icon="solar:trash-bin-trash-bold-duotone" class="align-middle"></iconify-icon>

                                        </button>

                                    </form>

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

                {{ $messages->appends(request()->query())->links() }}

            </div>

        </div>

    </div>
@endsection
