@extends('admin.master')

@section('content')

<div class="container mt-3">

    <!-- BREADCRUMB -->
    <div class="bg-body-secondary p-2 mb-3 rounded d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-primary">Home</a>
            <span class="mx-2">></span>
            <span class="text-primary fw-semibold">Create Message</span>
        </div>
        <div>
            <a href="{{ route('admin.message.student') }}" class="btn btn-primary btn-sm">
                <i class="bx bxs-send"></i> Sent Messages
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- FORM -->
    <form action="{{ route('admin.message.store') }}" method="POST">
        @csrf

        <!-- CARD -->
        <div class="card shadow-sm">
            <div class="card-body">

                <!-- SUBJECT -->
                <div class="mb-3">
                    <label class="fw-semibold mb-1" for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required>
                    @error('subject')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- MESSAGE BODY -->
                <div class="mb-4">
                    <label class="fw-semibold mb-1" for="editor">Message Body</label>
                    <textarea id="editor" name="body" class="form-control @error('body') is-invalid @enderror" rows="8" required>{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <!-- SELECT SECTIONS -->
                <div class="row">

                    <!-- CENTERS -->
                    <div class="col-md-6 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Select Centers</h6>
                            <button type="button" class="btn btn-outline-secondary btn-sm py-0" id="select-all-centres">Toggle All</button>
                        </div>
                        <div class="border rounded p-3 bg-body-secondary" style="max-height: 300px; overflow-y: auto;">
                            @forelse($centres as $centre)
                                <div class="form-check mb-2">
                                    <input class="form-check-input centre-checkbox" type="checkbox" name="cid[]" value="{{ $centre->id }}" id="centre_{{ $centre->id }}" {{ is_array(old('cid')) && in_array($centre->id, old('cid')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="centre_{{ $centre->id }}">
                                        {{ $centre->name }}
                                    </label>
                                </div>
                            @empty
                                <span class="text-muted small">No centers available.</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- STUDENTS -->
                    <div class="col-md-6 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-semibold mb-0">Select Students</h6>
                            <button type="button" class="btn btn-outline-secondary btn-sm py-0" id="select-all-students">Toggle All</button>
                        </div>
                        <div class="border rounded p-3 bg-body-secondary" style="max-height: 300px; overflow-y: auto;">
                            @forelse($students as $student)
                                <div class="form-check mb-2 student-wrapper" data-centre-id="{{ $student->uid }}">
                                    <input class="form-check-input student-checkbox" type="checkbox" name="sid[]" value="{{ $student->stu_id }}" id="student_{{ $student->stu_id }}" {{ is_array(old('sid')) && in_array($student->stu_id, old('sid')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="student_{{ $student->stu_id }}">
                                        {{ $student->name }} ({{ $prifix . $student->stu_id }})
                                    </label>
                                </div>
                            @empty
                                <span class="text-muted small">No students available.</span>
                            @endforelse
                        </div>
                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="card-footer text-end bg-body-secondary">
                <button type="submit" class="btn btn-success px-4">Send Message</button>
            </div>

        </div>
    </form>

</div>

<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById('editor')) {
        CKEDITOR.replace('editor');
    }

    const centreCheckboxes = document.querySelectorAll('.centre-checkbox');
    const studentWrappers = document.querySelectorAll('.student-wrapper');

    // Filter students based on checked centers
    function filterStudents() {
        const checkedCentreIds = Array.from(document.querySelectorAll('.centre-checkbox:checked')).map(cb => cb.value);

        studentWrappers.forEach(wrapper => {
            const studentCentreId = wrapper.getAttribute('data-centre-id');
            const checkbox = wrapper.querySelector('.student-checkbox');
            
            if (checkedCentreIds.length === 0) {
                // If no center is selected, display all students
                wrapper.style.setProperty('display', 'block', 'important');
            } else {
                // If centers are selected, show only matching students
                if (checkedCentreIds.includes(studentCentreId)) {
                    wrapper.style.setProperty('display', 'block', 'important');
                } else {
                    wrapper.style.setProperty('display', 'none', 'important');
                    if (checkbox) {
                        checkbox.checked = false; // Uncheck hidden students
                    }
                }
            }
        });
    }

    centreCheckboxes.forEach(cb => {
        cb.addEventListener('change', filterStudents);
    });

    // Run once on load to filter in case of validation back-redirect (old inputs)
    filterStudents();

    // Toggle Select All Centres
    const selectAllCentresBtn = document.getElementById('select-all-centres');
    if (selectAllCentresBtn) {
        selectAllCentresBtn.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('.centre-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => {
                cb.checked = !allChecked;
                // Dispatch change event to trigger filterStudents listener
                cb.dispatchEvent(new Event('change'));
            });
        });
    }

    // Toggle Select All Students (only for visible/filtered ones)
    const selectAllStudentsBtn = document.getElementById('select-all-students');
    if (selectAllStudentsBtn) {
        selectAllStudentsBtn.addEventListener('click', function() {
            const visibleCheckboxes = Array.from(document.querySelectorAll('.student-wrapper'))
                .filter(wrapper => wrapper.style.display !== 'none')
                .map(wrapper => wrapper.querySelector('.student-checkbox'))
                .filter(cb => cb !== null);

            const allChecked = visibleCheckboxes.every(cb => cb.checked);
            visibleCheckboxes.forEach(cb => cb.checked = !allChecked);
        });
    }
});
</script>
@endsection