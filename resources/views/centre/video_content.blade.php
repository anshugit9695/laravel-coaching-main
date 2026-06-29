@extends('centre.master')

@section('content')

<div class="container-fluid">

    <!-- BREADCRUMB / HEADER -->
    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="text-danger">
                <i class="fa fa-video-camera"></i> Video Content
            </h4>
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

    <!-- ADD VIDEO CARD -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0">Add Video</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('centre.video.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row align-items-end">
                    
                    <!-- TITLE -->
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1" for="type">Title</label>
                        <input type="text" name="type" id="type" class="form-control" placeholder="Enter Video Title" required>
                    </div>

                    <!-- YOUTUBE LINK -->
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1" for="file">Option 1: YouTube Link / ID</label>
                        <input type="text" name="file" id="file" class="form-control" placeholder="Paste YouTube link or ID">
                    </div>

                    <!-- UPLOAD FILE -->
                    <div class="col-md-4">
                        <label class="fw-semibold mb-1" for="video_file">Option 2: Upload Video File</label>
                        <input type="file" name="video_file" id="video_file" class="form-control" accept="video/*">
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="fa fa-plus"></i> Add Video
                    </button>
                    <span class="text-muted small ms-2">* Provide either a YouTube link OR upload a video file.</span>
                </div>
            </form>
        </div>
    </div>

    <!-- VIDEO LIST -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h5 class="mb-0">Video List</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Video</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($videos as $video)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <!-- Play Video Trigger -->
                                    <button class="btn btn-sm btn-outline-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#playVideo{{ $video->id }}">
                                        <i class="fa fa-play-circle align-middle fs-5 me-1"></i> Play Video
                                    </button>

                                    <!-- PLAY VIDEO MODAL -->
                                    <div class="modal fade" id="playVideo{{ $video->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content bg-dark text-white">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title">{{ $video->text }}</h5>
                                                    <button type="button" class="btn-close btn-close-white text-white" style="filter: invert(1);" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-0 text-center bg-black">
                                                    @if(str_starts_with($video->file, 'upload/'))
                                                        <video src="{{ asset($video->file) }}" controls class="w-100" style="max-height: 500px;"></video>
                                                    @else
                                                        <div class="ratio ratio-16x9">
                                                            <iframe src="https://www.youtube.com/embed/{{ $video->file }}" allowfullscreen></iframe>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $video->text }}</td>
                                <td>
                                    <!-- Assign Students Button -->
                                    <button class="btn btn-warning btn-sm me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#assignModal{{ $video->id }}">
                                        <i class="fa fa-users"></i> Assign Students
                                    </button>

                                    <!-- Delete Button (Only if uploaded by this center) -->
                                    @if($video->admin_ids == Auth::guard('centre')->id())
                                        <form action="{{ route('centre.video.delete', $video->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this video?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endif

                                    <!-- ASSIGN STUDENTS MODAL -->
                                    <div class="modal fade" id="assignModal{{ $video->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content text-left">
                                                <form method="POST" action="{{ route('centre.video.assign-students') }}">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $video->id }}">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Assign Students</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <b class="d-block mb-2 text-dark">Select Students</b>
                                                        
                                                        <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto; background-color: #f9f9f9; color: #333;">
                                                            @php
                                                                $assignedStudents = \App\Models\Category3Student::where('admin_id', Auth::guard('centre')->id())
                                                                    ->where('category3_id', $video->id)
                                                                    ->value('student_ids');
                                                                $arr_student_ids_pre = explode(',', $assignedStudents ?? '');
                                                            @endphp
                                                            <table class="table table-striped table-hover mb-0">
                                                                @forelse($students as $student)
                                                                    <tr>
                                                                        <td width="30">
                                                                            <input type="checkbox" name="arr_student_ids[]" value="{{ $student->stu_id }}" id="stu_vassign_{{ $video->id }}_{{ $student->stu_id }}" {{ in_array($student->stu_id, $arr_student_ids_pre) ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td>
                                                                            <label for="stu_vassign_{{ $video->id }}_{{ $student->stu_id }}" class="mb-0 fw-normal small w-100 cursor-pointer text-dark">
                                                                                <strong>Roll No:</strong> {{ $student->stu_id }}<br>
                                                                                <strong>Name:</strong> {{ $student->name }} ({{ $student->mobile }})
                                                                            </label>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td class="text-center text-muted small py-3">No students found.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-save"></i> Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END ASSIGN MODAL -->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No videos found.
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const videoModals = document.querySelectorAll('.modal[id^="playVideo"]');
    videoModals.forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function () {
            // If local video tag, pause it
            const video = modal.querySelector('video');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
            // If youtube iframe, reload its src to stop playing
            const iframe = modal.querySelector('iframe');
            if (iframe) {
                const src = iframe.src;
                iframe.src = '';
                iframe.src = src;
            }
        });
    });
});
</script>
@endpush
