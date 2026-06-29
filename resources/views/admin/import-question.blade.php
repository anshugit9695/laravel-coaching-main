@extends('admin.master')

@section('content')

    <div class="container mt-4">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>
        @endif

        <!-- HEADER -->
        <div class="bg-light p-3 mb-3 rounded shadow-sm d-flex align-items-center">

            <span class="me-2 text-danger fs-5">
                <i class="bi bi-file-earmark-text"></i>
            </span>

            <h5 class="mb-0 text-danger fw-semibold">
                Import Question
            </h5>

        </div>

        <!-- CARD -->
        <div class="card shadow-sm">

            <div class="card-body">

                <form action="{{ route('admin.questions.import') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <!-- LABEL -->
                    <label class="fw-semibold mb-2">
                        Upload Question CSV File
                    </label>

                    <!-- FILE + BUTTON -->
                    <div class="d-flex align-items-center gap-3 flex-wrap">

                        <!-- FILE INPUT -->
                        <div style="min-width:300px;">

                            <input type="file" name="file" class="form-control" required>

                        </div>

                        <!-- IMPORT BUTTON -->
                        <button type="submit" class="btn btn-primary px-3 shadow-sm">

                            <i class="bi bi-upload"></i>
                            Import

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection
