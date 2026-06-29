@extends('admin.master')

@section('content')
    <div class="row">

        <div class="col-xl-12">

            <!-- TITLE -->

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h4 class="mb-0">

                    Question Category

                </h4>

            </div>

            <!-- SUCCESS MESSAGE -->

            @if (session('success'))
                <div class="alert alert-success">

                    {{ session('success') }}

                </div>
            @endif

            <!-- ADD CATEGORY -->

            <div class="card mb-4">

                <div class="card-body">

                    <form method="POST" action="{{ route('admin.question.category.store') }}">

                        @csrf

                        <div class="row align-items-end">

                            <div class="col-md-4">

                                <label class="fw-bold">

                                    Question Category

                                </label>

                                <input type="text" name="qcategory" class="form-control"
                                    placeholder="Enter Question Category" value="{{ old('qcategory') }}">

                                @error('qcategory')
                                    <small class="text-danger">

                                        {{ $message }}

                                    </small>
                                @enderror

                            </div>

                            <div class="col-md-2">

                                <button type="submit" class="btn btn-primary">

                                    <i class="fas fa-plus"></i>
                                    Add

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- TABLE -->

            <div class="card">

                <div class="card-body">

                    <p class="text-muted">

                        Showing
                        {{ $categories->firstItem() ?? 0 }}
                        -
                        {{ $categories->lastItem() ?? 0 }}

                        of

                        {{ $categories->total() }}
                        entries

                    </p>

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th width="80">

                                        S.No.

                                    </th>

                                    <th>

                                        Category Name

                                    </th>

                                    <th width="220" class="text-center">

                                        Action

                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($categories as $key => $category)
                                    <tr>

                                        <td>

                                            {{ $categories->firstItem() + $key }}

                                        </td>

                                        <td>

                                            {{ $category->qcategory }}

                                        </td>

                                        <td class="text-center">

                                            <!-- EDIT BUTTON -->

                                            <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $category->id }}">

                                                <i class="fas fa-pen"></i>
                                                Edit

                                            </button>

                                            <!-- DELETE -->

                                            <a href="{{ route('admin.question.category.delete', $category->id) }}"
                                                onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">

                                                Delete

                                            </a>

                                        </td>

                                    </tr>

                                    <!-- EDIT MODAL -->

                                    <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1">

                                        <div class="modal-dialog">

                                            <div class="modal-content">

                                                <div class="modal-header">

                                                    <h5 class="modal-title">

                                                        Edit Category

                                                    </h5>

                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">

                                                    </button>

                                                </div>

                                                <form method="POST"
                                                    action="{{ route('admin.question.category.update', $category->id) }}">

                                                    @csrf

                                                    <div class="modal-body">

                                                        <label class="fw-bold mb-2">

                                                            Category Name

                                                        </label>

                                                        <input type="text" name="qcategory" class="form-control"
                                                            value="{{ $category->qcategory }}">

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">

                                                            Close

                                                        </button>

                                                        <button type="submit" class="btn btn-success">

                                                            Update

                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <tr>

                                        <td colspan="3" class="text-center text-danger">

                                            No Data Found

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->

                    <div class="mt-3">

                        {{ $categories->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
