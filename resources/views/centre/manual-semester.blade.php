@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="page-title-box">
            <h4 class="mb-0">View Result</h4>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Roll No</th>
                                <th>Semester</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($results as $result)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        SKI{{ $result->sid }}
                                    </td>

                                    <td>
                                        {{ $result->semester }}
                                    </td>

                                    <td>

                                        <a href="{{ route('centre.marksheet', [
                                            'id' => $result->sid,
                                            'sem' => $result->semester,
                                            'rid' => $result->id,
                                        ]) }}"
                                            target="_blank" class="btn btn-success btn-sm">

                                            Marksheet

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center">
                                        No Match Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>
@endsection
