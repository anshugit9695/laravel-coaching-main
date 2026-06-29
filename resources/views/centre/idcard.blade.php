@extends('centre.master')

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h4>ID CARD</h4>
            </div>

            <div class="card-body">

                {{-- Search Form --}}
                <form method="GET" action="{{ route('centre.idcard.index') }}">

                    <div class="row">

                        <div class="col-md-6">
                            <label>Search Here</label>

                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search Student">
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-success mt-4">
                                Search
                            </button>
                        </div>

                    </div>

                </form>

                <hr>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="GET" action="{{ route('centre.idcard.generate') }}">

                    <table class="table table-bordered">

                        <thead>

                            <tr class="text-center">

                                <th>S.No.</th>
                                <th>Roll No</th>
                                <th>Reg No</th>
                                <th>Image</th>
                                <th>Student</th>

                                <th>

                                    Action

                                    <br>

                                     <input type="checkbox" id="selectAll">

                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($students as $key => $student)
                                <tr class="text-center">

                                    <td>
                                        {{ $students->firstItem() + $key }}
                                    </td>

                                    <td>
                                        {{ $student->stu_id }}
                                    </td>

                                    <td>
                                        REG{{ $student->stu_id }}
                                    </td>

                                    <td>

                                        <img src="{{ asset('certificate/center/' . $student->image) }}" height="50">

                                    </td>

                                    <td>
                                        {{ $student->name }}
                                    </td>

                                    <td>

                                        <input type="checkbox" name="atd[]" class="student-checkbox" value="{{ $student->stu_id }}">

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center text-danger">

                                        No Match Found

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                    <button type="submit" class="btn btn-success w-100">

                        Generate ID Card

                    </button>

                </form>

                <br>

                {{ $students->links() }}

            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            function initSelectAll() {
                const selectAll = document.getElementById("selectAll");
                const checkboxes = document.querySelectorAll(".student-checkbox");

                if (selectAll) {
                    // Select/Deselect All
                    selectAll.addEventListener("change", function () {
                        checkboxes.forEach(function (checkbox) {
                            checkbox.checked = selectAll.checked;
                        });
                    });

                    // Update Select All when individual checkboxes change
                    checkboxes.forEach(function (checkbox) {
                        checkbox.addEventListener("change", function () {
                            const checked = document.querySelectorAll(".student-checkbox:checked").length;
                            selectAll.checked = checked === checkboxes.length;
                        });
                    });
                }
            }

            if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", initSelectAll);
            } else {
                initSelectAll();
            }
        })();
    </script>
@endpush