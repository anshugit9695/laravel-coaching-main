@extends('student.master')
@section('content')
<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="flex items-center flex-wrap justify-between gap20 mb-30">
        <h3>Order List</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li>
                <a href="index.html">
                    <div class="text-tiny">Dashboard</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <a href="oder-list.html">
                    <div class="text-tiny">Order</div>
                </a>
            </li>
            <li>
                <i class="icon-chevron-right"></i>
            </li>
            <li>
                <div class="text-tiny">Order List</div>
            </li>
        </ul>
    </div>
    <!-- order-list -->
    <div class="wg-box">
        <!-- TOP INFO SECTION -->
        <div style="display:flex; flex-wrap:wrap; gap:15px; margin-bottom:20px;">

            <!-- Left Info -->
            <div style="flex:1; min-width:300px;">
                <div style="background:#ff1493; color:#fff; padding:10px; font-weight:bold; margin-bottom:10px;">
                    Name : {{ $student->name }}
                </div>

                <div style="background:#ff1493; color:#fff; padding:10px; font-weight:bold;">
                    Course : {{ $student->courseData->course_name ?? 'N/A' }}
                </div>
            </div>

            <!-- Right Info -->
            <div style="flex:1; min-width:300px;">
                <div style="background:#ff1493; color:#fff; padding:10px; font-weight:bold; margin-bottom:10px;">
                    Guardian Name : {{ $student->guardian ?? 'N/A' }}
                </div>

                <div style="background:#ff1493; color:#fff; padding:10px; font-weight:bold;">
                    Joining Date : {{ $student->joining_date ? \Carbon\Carbon::parse($student->joining_date)->format('d-m-Y') : 'N/A' }}
                </div>
            </div>
        </div>

        <!-- FEES BOXES -->
        <div style="display:flex; flex-wrap:wrap; gap:15px; margin-bottom:30px;">

            @php 
                $courseFee = (float)($student->fees ?? 0);
                $discount = (float)($student->discount ?? 0);
                $dueFees = ($courseFee - $discount) - $paidFees;
            @endphp
            <div
                style="flex:1; min-width:220px; background:linear-gradient(45deg,#7b2ff7,#f107a3); color:#fff; padding:20px; font-weight:bold;">
                Course Fee - ₹ {{ round($courseFee, 2) }}
            </div>

            <div style="flex:1; min-width:220px; background:green; color:#fff; padding:20px; font-weight:bold;">
                Paid Fees - ₹ {{ round($paidFees, 2) }}
            </div>

            <div style="flex:1; min-width:220px; background:red; color:#fff; padding:20px; font-weight:bold;">
                Due Fees - ₹ {{ round(max($dueFees, 0), 2) }}
            </div>

            <div style="flex:1; min-width:220px; background:#7bb3c9; color:#fff; padding:20px; font-weight:bold;">
                Discount - ₹ {{ round($discount, 2) }}
            </div>

        </div>

        <div class="wg-table table-all-order">
            <ul class="table-title bg-dark-1 flex gap20 mb-14">
                
                <li>
                    <div class="body-title">S No.</div>
                </li>
                <li>
                    <div class="body-title">Date</div>
                </li>
                <li>
                    <div class="body-title">Ammount</div>
                </li>
                <li>
                    <div class="body-title">Remark</div>
                </li>
                
                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @forelse($instalments as $index => $instalment)
                <li class="wg-product item-row gap20">
                    <div class="body-text text-main-dark mt-4">
                        {{ $index + 1 }}
                    </div>
                    <div class="body-text text-main-dark mt-4">
                        {{ \Carbon\Carbon::parse($instalment->date)->format('d-m-Y') }}
                    </div>
                    <div class="body-text text-main-dark mt-4">
                        ₹ {{ round((float)$instalment->amount, 2) }}
                    </div>
                    <div class="body-text text-main-dark mt-4">
                        {{ $instalment->remark ?? 'N/A' }}
                    </div>
                    <div class="body-text text-main-dark mt-4">
                        @if(in_array($instalment->id, $paidInstalments))
                            <span class="badge bg-success" style="padding: 5px 10px; border-radius: 4px; color: white;">Completed</span>
                        @else
                            <span class="badge bg-danger" style="padding: 5px 10px; border-radius: 4px; color: white;">Pending</span>
                        @endif
                    </div>
                </li>
                @empty
                <li class="wg-product item-row gap20">
                    <div class="body-text text-main-dark mt-4" style="text-align: center; width: 100%;">
                        No Match Found
                    </div>
                </li>
                @endforelse
            </ul>
        </div>
        <div class="divider"></div>
        <div class="flex items-center justify-between flex-wrap gap10">
            <div class="text-tiny color-body">Showing 10 entries</div>
            <ul class="wg-pagination">
                <li>
                    <a href="#"><i class="icon-chevron-left"></i></a>
                </li>
                <li>
                    <a href="#">1</a>
                </li>
                <li class="active">
                    <a href="#">2</a>
                </li>
                <li>
                    <a href="#">3</a>
                </li>
                <li>
                    <a href="#"><i class="icon-chevron-right"></i></a>
                </li>
            </ul>
        </div>
    </div>
    <!-- /order-list -->
</div>
<!-- /main-content-wrap -->
@endsection