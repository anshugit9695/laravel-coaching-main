@extends('admin.master')

@section('content')

<div class="container mt-3">

    <!-- BREADCRUMB / HEADER -->
    <div class="bg-body-secondary p-3 mb-3 rounded shadow-sm d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="me-2 text-danger fs-5">
                <i class="bx bx-video"></i>
            </span>
            <h5 class="mb-0 text-danger fw-semibold">Video Content</h5>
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
    <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0 fw-semibold">Add Video</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.video.store') }}" enctype="multipart/form-data">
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
                        <i class="bx bx-plus"></i> Add Video
                    </button>
                    <span class="text-muted small ms-2">* Provide either a YouTube link OR upload a video file.</span>
                </div>
            </form>
        </div>
    </div>

    <!-- VIDEO LIST -->
    <h5 class="fw-bold mb-3 text-dark-emphasis">Video List</h5>

    <!-- TABLE CARD -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="bg-body-secondary">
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
                                        <i class="bx bx-play-circle align-middle fs-5 me-1"></i>Play Video
                                    </button>

                                    <!-- PLAY VIDEO MODAL -->
                                    <div class="modal fade" id="playVideo{{ $video->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content bg-dark text-white">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title">{{ $video->text }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                    <!-- Assign Modal Trigger -->
                                    <button class="btn btn-warning btn-sm text-white me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $video->id }}" title="Assign">
                                        <i class="bx bx-pencil"></i> Assign
                                    </button>

                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.video.delete', $video->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this video?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                            <i class="bx bx-trash"></i> Delete
                                        </button>
                                    </form>

                                    <!-- ASSIGN MODAL -->
                                    <div class="modal fade" id="edit{{ $video->id }}" tabindex="-1" aria-labelledby="editLabel{{ $video->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('admin.video.update', $video->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editLabel{{ $video->id }}">Update Video Assignment</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        
                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1">Name</label>
                                                            <input type="text" class="form-control" name="text" value="{{ $video->text }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1">YouTube Link / ID</label>
                                                            <input type="text" class="form-control" name="text2" value="{{ !str_starts_with($video->file, 'upload/') ? $video->file : '' }}" placeholder="Paste YouTube link or ID">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1 d-block">Or Replace Video File</label>
                                                            @if(str_starts_with($video->file, 'upload/'))
                                                                <div class="mb-2 small text-muted">
                                                                    <i class="bx bx-file-play text-primary fs-5 align-middle"></i>
                                                                    <span class="align-middle">Current file: {{ basename($video->file) }}</span>
                                                                </div>
                                                            @endif
                                                            <input type="file" name="video_file" class="form-control" accept="video/*">
                                                        </div>

                                                        <hr>

                                                        <b class="d-block mb-2">Select Target Centers</b>
                                                        <div class="border rounded p-3 bg-body-secondary" style="max-height: 200px; overflow-y: auto;">
                                                            @php
                                                                $assignedCentres = explode(',', $video->admin_ids);
                                                            @endphp
                                                            @forelse($centres as $centre)
                                                                <div class="form-check mb-2">
                                                                    <input type="checkbox" name="arr_admin_ids[]" value="{{ $centre->id }}" id="centre_assign_{{ $video->id }}_{{ $centre->id }}" class="form-check-input" {{ in_array($centre->id, $assignedCentres) ? 'checked' : '' }}>
                                                                    <label for="centre_assign_{{ $video->id }}_{{ $centre->id }}" class="form-check-label small">
                                                                        {{ $centre->name }} ({{ $centre->phone }})
                                                                    </label>
                                                                </div>
                                                            @empty
                                                                <span class="text-muted small">No centers available.</span>
                                                            @endforelse
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer bg-light-subtle">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-success btn-sm"><i class="bx bx-save"></i> Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END MODAL -->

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

@push('js')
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