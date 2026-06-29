{{-- resources/views/edit_center_course.blade.php --}}

@extends('centre.master')

@section('content')

    <div class="container-fluid">

        <!-- Header -->
        <div class="row mb-3">

            <div class="col-md-12">

                <h4 class="text-danger">
                    <i class="fa fa-file"></i> Edit Courses
                </h4>

            </div>

        </div>

        <!-- Card -->
        <div class="card shadow">

            <div class="card-body">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>
                @endif

                <form action="{{ route('center.course.update', $course->id) }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        {{-- Status --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status" class="form-control">

                                <option value="1" {{ $course->status == 1 ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ $course->status == 0 ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                        </div>

                        {{-- Fees --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label">
                                Update Fees
                            </label>

                            <input type="text" name="new_fees" class="form-control" value="{{ $course->new_fees }}">

                        </div>

                        {{-- Submit --}}
                        <div class="col-md-3 mb-3 d-flex align-items-end">

                            <button type="submit" class="btn btn-success">

                                Submit

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
