{{-- resources/views/centre/manual_result.blade.php --}}

@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <!-- PAGE TITLE -->
        <div class="row mb-3">

            <div class="col-12">

                <div class="card">

                    <div class="card-body">

                        <h4 class="text-danger">

                            Manual Marksheet

                        </h4>

                    </div>

                </div>

            </div>

        </div>

        <!-- FORM -->
        <div class="card mb-4">

            <div class="card-body">

                <form action="{{ route('centre.manual.result.store') }}" method="POST">

                    @csrf

                    <div class="row">

                        <!-- STUDENT -->
                        <div class="col-md-4 mb-3">

                            <label>
                                Select Student
                            </label>

                            <select name="student" class="form-control" required>

                                <option value="">
                                    Select Student
                                </option>

                                @foreach ($students as $student)
                                    <option value="{{ $student->stu_id }}">

                                        {{ $student->name }}
                                        (STI{{ $student->stu_id }})
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <!-- DATE -->
                        <div class="col-md-3 mb-3">

                            <label>
                                Date
                            </label>

                            <input type="date" name="date" class="form-control" required>

                        </div>

                        <!-- SEMESTER -->
                        <div class="col-md-3 mb-3">

                            <label>
                                Semester
                            </label>

                            <input type="text" name="semester" class="form-control" required>

                        </div>

                    </div>

                    <hr>

                    <h5 class="mb-3">
                        Add Marks And Subjects
                    </h5>

                    <table class="table table-bordered" id="customFields">

                        <tr>

                            <td>

                                <input type="text" name="sub1" class="form-control mb-2" placeholder="Subject">

                                <input type="text" name="theory1" class="form-control mb-2" placeholder="Theory">

                                <input type="text" name="practical1" class="form-control mb-2" placeholder="Practical">

                                <input type="text" name="min_marks1" class="form-control mb-2" placeholder="Min Marks">

                                <input type="text" name="full1" class="form-control mb-2" placeholder="Full Marks">

                                <input type="text" name="marks1" class="form-control mb-2" placeholder="Marks Obtained">

                                <button type="button" class="btn btn-success addCF">

                                    Add

                                </button>

                            </td>

                        </tr>

                    </table>

                    <input type="hidden" name="num" id="num" value="1">

                    <button type="submit" class="btn btn-primary">

                        Submit

                    </button>

                </form>

            </div>

        </div>

        <!-- RESULT TABLE -->
        <div class="card">

            <div class="card-body">

                <h4 class="mb-3">

                    Result List

                </h4>

                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead class="table-dark">

                            <tr>

                                <th>S.No.</th>

                                <th>Roll No</th>

                                <th>Student</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($results as $key => $result)
                                <tr>

                                    <td>
                                        {{ $key + 1 }}
                                    </td>

                                    <td>
                                        STI{{ $result->stu_id }}
                                    </td>

                                    <td>

                                        <img src="{{ asset('storage/' . $result->image) }}" width="50" height="50">

                                        <br>

                                        {{ $result->name }}

                                    </td>

                                    <td>

                                        <a href="{{ route('centre.view.result', $result->stu_id) }}"
                                            class="btn btn-success btn-sm">

                                            Marksheet

                                        </a>

                                        <a href="{{ route('centre.certificate.approve', $result->stu_id) }}" class="btn btn-primary btn-sm" target="_blank">

                                            Certificate

                                        </a>

                                        <a href="#" class="btn btn-warning btn-sm">

                                            Edit Marks

                                        </a>

                                        <a href="{{ route('centre.manual.result.delete', $result->id) }}"
                                            class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">

                                            Delete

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

    <!-- DYNAMIC SUBJECT SCRIPT -->
    <script>
        let x = 1;

        document.querySelector('.addCF').addEventListener('click', function() {

            document.getElementById('num').value = x;

            let html = `
        <tr>
            <td>

                <input type="text"
                       name="sub${x}"
                       class="form-control mb-2"
                       placeholder="Subject">

                <input type="text"
                       name="theory${x}"
                       class="form-control mb-2"
                       placeholder="Theory">

                <input type="text"
                       name="practical${x}"
                       class="form-control mb-2"
                       placeholder="Practical">

                <input type="text"
                       name="min_marks${x}"
                       class="form-control mb-2"
                       placeholder="Min Marks">

                <input type="text"
                       name="full${x}"
                       class="form-control mb-2"
                       placeholder="Full Marks">

                <input type="text"
                       name="marks${x}"
                       class="form-control mb-2"
                       placeholder="Marks Obtained">

                <button type="button"
                        class="btn btn-danger removeCF">

                    Remove

                </button>

            </td>
        </tr>
        `;

            document
                .getElementById('customFields')
                .insertAdjacentHTML('beforeend', html);

            x++;
        });

        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('removeCF')) {

                e.target.closest('tr').remove();
            }
        });
    </script>
@endsection
