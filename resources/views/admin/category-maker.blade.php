@extends('admin.master')

@section('content')

<div class="container mt-3">

    <!-- BREADCRUMB / HEADER -->
    <div class="bg-body-secondary p-3 mb-3 rounded shadow-sm d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <span class="me-2 text-danger fs-5">
                <i class="bx bx-layer"></i>
            </span>
            <h5 class="mb-0 text-danger fw-semibold">Category Maker</h5>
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

    <!-- ADD CATEGORY CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-header py-3">
            <h5 class="mb-0 fw-semibold">Add Category</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.category-maker.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row align-items-end">
                    
                    <!-- NAME -->
                    <div class="col-md-5 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1" for="type">Name</label>
                        <input type="text" name="type" id="type" class="form-control" placeholder="Enter Category Name" required>
                    </div>

                    <!-- IMAGE -->
                    <div class="col-md-5 mb-3 mb-md-0">
                        <label class="fw-semibold mb-1" for="element">Image</label>
                        <input type="file" name="element" id="element" class="form-control" accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml" required>
                        <span class="text-muted small d-block mt-1">* Max file size: 5MB (Formats: JPG, PNG, JPEG, GIF, SVG)</span>
                    </div>

                    <!-- BUTTON -->
                    <div class="col-md-2 text-end text-md-start">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bx bx-plus"></i> Add
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- CATEGORY LIST -->
    <h5 class="fw-bold mb-3 text-dark-emphasis">Categories</h5>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="bg-body-secondary">
                            <th>Sr. No.</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $row)
                            <tr>
                                <td>{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</td>
                                <td>
                                    @if($row->file && file_exists(public_path($row->file)))
                                        <img src="{{ asset($row->file) }}" width="70" height="70" class="border rounded object-cover shadow-sm">
                                    @else
                                        <div class="bg-secondary text-white rounded border d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px;">
                                            <i class="bx bx-image fs-3"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $row->text }}</td>
                                <td>
                                    <!-- Edit Modal Trigger -->
                                    <button class="btn btn-warning btn-sm text-white me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $row->id }}">
                                        <i class="bx bx-pencil"></i> Edit
                                    </button>

                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.category-maker.delete', $row->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm">
                                            <i class="bx bx-trash"></i> Delete
                                        </button>
                                    </form>

                                    <!-- EDIT MODAL -->
                                    <div class="modal fade" id="edit{{ $row->id }}" tabindex="-1" aria-labelledby="editLabel{{ $row->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('admin.category-maker.update', $row->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editLabel{{ $row->id }}">Update Category</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        
                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1">Name</label>
                                                            <input type="text" class="form-control" name="text" value="{{ $row->text }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="fw-semibold mb-1 d-block">Category Image</label>
                                                            <div class="mb-2">
                                                                @if($row->file && file_exists(public_path($row->file)))
                                                                    <img src="{{ asset($row->file) }}" class="border rounded object-cover shadow-sm" style="width: 75px; height: 75px;">
                                                                @endif
                                                            </div>
                                                            <input type="file" name="file" class="form-control" accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml">
                                                            <span class="text-muted small d-block mt-1">* Max file size: 5MB (Formats: JPG, PNG, JPEG, GIF, SVG)</span>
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
                                    <!-- END EDIT MODAL -->

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($categories->hasPages())
            <div class="card-footer bg-transparent py-3">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

</div>

@endsection