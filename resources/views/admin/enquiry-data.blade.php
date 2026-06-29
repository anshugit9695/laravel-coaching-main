@extends('admin.master')

@section('content')
    <div class="container mt-4">

        <!-- TITLE -->
        <h4 class="mb-3">Enquiry Data</h4>

        <!-- TABLE CARD -->
        <div class="card shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table align-middle mb-0">

                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($enquiries as $key => $enquiry)
                                <tr>
                                    <td>{{ $enquiries->firstItem() + $key }}</td>
                                    <td>{{ $enquiry->name }}</td>
                                    <td>{{ $enquiry->email }}</td>
                                    <td>{{ $enquiry->phone }}</td>
                                    <td>{{ $enquiry->subject ?? '-' }}</td>
                                    <td>{{ $enquiry->message ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($enquiry->created_at)->format('d M Y') }}</td>

                                    <td>
                                        <form action="{{ route('enquiry.delete', $enquiry->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No Enquiry Found</td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

            <!-- PAGINATION -->
            <div class="card-footer d-flex justify-content-between align-items-center">

                <div>
                    Showing {{ $enquiries->firstItem() }} to {{ $enquiries->lastItem() }}
                    of {{ $enquiries->total() }} entries
                </div>

                <div>
                    {{ $enquiries->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
