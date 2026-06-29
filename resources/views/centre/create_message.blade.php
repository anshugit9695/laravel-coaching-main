@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3>Create Message</h3>
            </div>

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('centre.message.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">
                        <label>Subject</label>

                        <input type="text" name="subject" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Message Body</label>

                        <textarea name="body" rows="6" class="form-control" required></textarea>
                    </div>

                    <hr>

                    <h5>Select Students</h5>

                    <div class="border p-3" style="height:400px;overflow-y:auto;">

                        @foreach ($students as $student)
                            <div class="form-check">

                                <input class="form-check-input" type="checkbox" name="sid[]"
                                    value="{{ $student->stu_id }}" id="stu{{ $student->stu_id }}">

                                <label class="form-check-label" for="stu{{ $student->stu_id }}">

                                    {{ $student->name }}
                                    ({{ $student->stu_id }})
                                </label>

                            </div>
                        @endforeach

                    </div>

                    <div class="mt-4 text-center">

                        <button type="submit" class="btn btn-success px-5">

                            Send Message

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endsection
