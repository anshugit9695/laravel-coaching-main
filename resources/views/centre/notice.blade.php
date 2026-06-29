@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>Message / Notice</h4>
            </div>

            <div class="card-body">

                <form method="GET">

                    <div class="row">

                        <div class="col-md-3">
                            <label>Message</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Keyword">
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

                <p>
                    Showing
                    <strong>{{ $notices->firstItem() ?? 0 }}</strong>
                    -
                    <strong>{{ $notices->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $notices->total() }}</strong>
                    entries
                </p>

                <table class="table table-bordered">

                    <tbody>

                        @forelse($notices as $notice)
                            <tr>

                                <td>

                                    <a href="{{ route('centre.notice.show', $notice->id) }}"
                                        style="text-decoration:none;color:black;">

                                        <strong>
                                            {{ $notice->description }}
                                        </strong>

                                        -

                                        {{ \Illuminate\Support\Str::limit(strip_tags($notice->description2), 130) }}

                                    </a>

                                </td>

                                <td width="180" class="text-end">
                                    {{ $notice->timestamp }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="2" class="text-center">
                                    No Match Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="mt-3">
                    {{ $notices->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
