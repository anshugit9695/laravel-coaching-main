@extends('admin.master')

@section('content')
    <div class="row">
        <div class="col-xl-12">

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

            {{-- ================= ADD QUESTION FORM ================= --}}
            <form method="POST" action="{{ route('admin.questions.store') }}">
                @csrf

                <div class="card mb-4">
                    <div class="card-body">

                        <h4 class="mb-3">Question</h4>

                        <textarea name="question" id="question_editor" class="form-control">
{{ old('question') }}
</textarea>

                    </div>
                </div>

                {{-- ================= OPTIONS ================= --}}
                <div class="row">

                    {{-- OPTION 1 --}}
                    <div class="col-md-6 mb-4">
                        <label class="fw-bold">
                            <input type="radio" name="correct" value="1" required>
                            Option 1
                        </label>

                        <textarea name="option1" id="option1" class="form-control">
{{ old('option1') }}
</textarea>
                    </div>

                    {{-- OPTION 2 --}}
                    <div class="col-md-6 mb-4">
                        <label class="fw-bold">
                            <input type="radio" name="correct" value="2">
                            Option 2
                        </label>

                        <textarea name="option2" id="option2" class="form-control">
{{ old('option2') }}
</textarea>
                    </div>

                    {{-- OPTION 3 --}}
                    <div class="col-md-6 mb-4">
                        <label class="fw-bold">
                            <input type="radio" name="correct" value="3">
                            Option 3
                        </label>

                        <textarea name="option3" id="option3" class="form-control">
{{ old('option3') }}
</textarea>
                    </div>

                    {{-- OPTION 4 --}}
                    <div class="col-md-6 mb-4">
                        <label class="fw-bold">
                            <input type="radio" name="correct" value="4">
                            Option 4
                        </label>

                        <textarea name="option4" id="option4" class="form-control">
{{ old('option4') }}
</textarea>
                    </div>

                </div>

                {{-- ================= MARK + CATEGORY ================= --}}
                <div class="row mb-4">

                    <div class="col-md-2">
                        <label class="fw-bold">Mark</label>

                        <input type="number" name="mark" class="form-control" value="{{ old('mark') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-bold">Select Question Category</label>

                        <div class="mt-2">

                            <div>
                                <input type="radio" name="questioncategory" value="DOAP" required>
                                Diploma Office Automation & Publishing (DOAP)
                            </div>

                            <div>
                                <input type="radio" name="questioncategory" value="MDCA">
                                Master Diploma in Computer Application (MDCA)
                            </div>

                            <div>
                                <input type="radio" name="questioncategory" value="ADCTT">
                                Advance Diploma in Computer Teacher Training
                            </div>

                            <div>
                                <input type="radio" name="questioncategory" value="ADITM">
                                Advance Diploma in Information Technology & Management
                            </div>

                            <div>
                                <input type="radio" name="questioncategory" value="Programming">
                                Programming
                            </div>

                            <div>
                                <input type="radio" name="questioncategory" value="Web Designing">
                                Web Designing
                            </div>

                            <div>
                                <input type="radio" name="questioncategory" value="Hardware Networking">
                                Basic Hardware and Networking
                            </div>

                            <div>
                                <input type="radio" name="questioncategory" value="Personality Development">
                                Personality Development Program
                            </div>

                        </div>
                    </div>

                </div>

                <button type="submit" class="btn btn-success mb-4">
                    Add Question
                </button>

            </form>

            {{-- ================= SEARCH FORM ================= --}}
            <form method="GET" action="{{ route('admin.questions.index') }}">

                <div class="row mb-4">

                    <div class="col-md-6">
                        <label>Question/Option wise search</label>

                        <input type="text" name="search" class="form-control" placeholder="Search Question / Option"
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-success w-100">
                            Search
                        </button>
                    </div>

                </div>

            </form>

            {{-- ================= DATE SEARCH ================= --}}
            <form method="GET" action="{{ route('admin.questions.index') }}">

                <div class="row mb-4">

                    <div class="col-md-4">
                        <label>Start Date</label>

                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-4">
                        <label>End Date</label>

                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-success w-100">
                            Search
                        </button>
                    </div>

                </div>

            </form>

            {{-- ================= TABLE ================= --}}
            <h3 class="mb-3">Questions</h3>

            <div class="table-responsive">

                <table class="table align-middle table-bordered">

                    <thead class="bg-light">
                        <tr>
                            <th>S.No.</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Question</th>
                            <th>Mark</th>
                            <th>Option1</th>
                            <th>Option2</th>
                            <th>Option3</th>
                            <th>Option4</th>
                            <th>Correct</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($questions as $key => $question)
                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($question->date)->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if ($question->status == 1)
                                        <span class="text-success fs-5">✔</span>
                                    @else
                                        <span class="text-danger fs-5">✘</span>
                                    @endif
                                </td>

                                <td>
                                    {!! Str::limit(strip_tags($question->question), 30) !!}
                                </td>

                                <td>{{ $question->mark }}</td>

                                <td>{!! $question->option1 !!}</td>
                                <td>{!! $question->option2 !!}</td>
                                <td>{!! $question->option3 !!}</td>
                                <td>{!! $question->option4 !!}</td>

                                <td class="text-success">
                                    ✔ Option {{ $question->correct }}
                                </td>

                                <td>

                                    {{-- <a href="{{ route('admin.questions.edit', $question->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-pen"></i>
                                    </a> --}}

                                    <form action="{{ route('admin.questions.delete', $question->question_id) }}"
                                        method="POST" class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure?')">

                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="text-center">
                                    No Questions Found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('question_editor');

        CKEDITOR.replace('option1');

        CKEDITOR.replace('option2');

        CKEDITOR.replace('option3');

        CKEDITOR.replace('option4');
    </script>
@endsection
