@extends('centre.master')

@section('content')

    <div class="container mt-4">

        <h4>Add Batch</h4>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('centre.batch.store') }}">
            @csrf

            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="batch_name" class="form-control" placeholder="Batch Name">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary">Add</button>
                </div>
            </div>
        </form>

        <hr>

        <!-- TABLE -->
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Status</th>
                    <th>Batch Name</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($batches as $key => $batch)
                    <tr>
                        <td>{{ $key + 1 }}</td>

                        <td>
                            @if ($batch->status == 1)
                                <span class="text-success">Active</span>
                            @else
                                <span class="text-danger">Inactive</span>
                            @endif
                        </td>

                        <td>{{ $batch->batch_name }}</td>

                        <td>
                            <a href="{{ route('centre.batch.students', $batch->batch_id) }}" class="btn btn-warning btn-sm">

                                Students

                            </a>

                            <a href="#" class="btn btn-info btn-sm">
                                Edit
                            </a>

                            <a href="{{ route('centre.batch.delete', $batch->batch_id) }}"
                                onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">
                                Delete
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

@endsection
