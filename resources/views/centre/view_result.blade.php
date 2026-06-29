@extends('centre.master')

@section('content')
    <section class="content">
        <div class="container-fluid">

            <div class="block-header">
                <ul class="breadcrumb">
                    <li class="text-danger">
                        <i class="fa fa-file"></i> View Result
                    </li>
                </ul>
            </div>

            <div class="row clearfix">

                <div class="col-lg-12">

                    <div class="card">

                        <div class="header">

                            <table class="table table-bordered">

                                <thead>

                                    <tr>
                                        <th>S.No.</th>
                                        <th>Roll No</th>
                                        <th>Semester</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($results as $key => $result)
                                        <tr>

                                            <td>
                                                {{ $key + 1 }}
                                            </td>

                                            <td>
                                                {{ $result->sid }}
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
                                                    class="btn btn-success btn-sm" target="_blank">

                                                    Marksheet

                                                </a>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="4" class="text-center">
                                                No Result Found
                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>
@endsection
