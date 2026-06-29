@extends('student.master')

@section('content')
<!-- Student Attendance Page -->
<div class="main-content-wrap">
	<div class="wg-box">
		<div class="flex items-center justify-between mb-20">
			<h3><i class="icon-file-text"></i> Student Attendence Report</h3>
		</div>

		<!-- Date Range Search -->
		<form method="GET" action="{{ url('/student/atten-report') }}" class="row g-3 mb-5 align-items-end">
			<div class="col-md-3">
				<label class="form-label fw-bold">From Date</label>
				<input type="date" name="date_first" value="{{ $request->date_first ?? '' }}" class="form-control">
			</div>
			<div class="col-md-3">
				<label class="form-label fw-bold">To Date</label>
				<input type="date" name="date_second" value="{{ $request->date_second ?? '' }}" class="form-control">
			</div>
			<div class="col-md-2">
				<button type="submit" class="btn btn-primary">Search</button>
			</div>
		</form>

		<!-- Single Date Search -->
		<form method="GET" action="{{ url('/student/atten-report') }}" class="row g-3 mb-5 align-items-end">
			<div class="col-md-3">
				<label class="form-label fw-bold">Select Date</label>
				<input type="date" name="single_date" value="{{ $request->single_date ?? '' }}" class="form-control">
			</div>
			<div class="col-md-2">
				<button type="submit" class="btn btn-success">Search</button>
			</div>
		</form>

		<!-- Absent Dates Table -->
		<div class="table-responsive mb-5">
			<table class="table table-bordered align-middle text-center">
				<thead>
					<tr>
						<th>S.No.</th>
						<th>Absent Dates</th>
						<th>Students</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>1</td>
						<td>
							@forelse($absentDates as $adate)
								<span class="badge bg-danger me-2">{{ \Carbon\Carbon::parse($adate)->format('d-m-Y') }}</span>
							@empty
								<span class="badge bg-success">No recent absences</span>
							@endforelse
						</td>
						<td class="fw-bold">{{ $student->name }}</td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- Attendance Search Results Table -->
		<div class="table-responsive">
			<table class="table align-middle text-center">
				<thead>
					<tr>
						<th>S.No.</th>
						<th>Date</th>
						<th>P/A</th>
					</tr>
				</thead>
				<tbody>
					@forelse($report as $index => $row)
					<tr>
						<td style="background-color: {{ $row['color'] }}; color: white; font-weight: bold;">{{ $index + 1 }}</td>
						<td style="background-color: {{ $row['color'] }}; color: white; font-weight: bold;">{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
						<td style="background-color: {{ $row['color'] }}; color: white; font-weight: bold;">
							{{ $row['status'] }}
						</td>
					</tr>
					@empty
					<tr>
						<td>1</td>
						<td></td>
						<td></td>
					</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</div>
</div>
@endsection
