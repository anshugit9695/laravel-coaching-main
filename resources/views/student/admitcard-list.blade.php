@extends('student.master')
@section('content')
<style>
/* Admit card list simple styles */
.page-header{background:#fafafa;border-bottom:1px solid #eee;padding:10px 16px;margin-bottom:12px}
.page-header h3{color:#b83c2f;margin:0;font-weight:600;display:flex;gap:8px;align-items:center}
</style>

<!-- main-content-wrap -->
<div class="main-content-wrap">
    <div class="page-header mb-4">
        <h3><i class="icon-file-text"></i> Admit Card</h3>
    </div>

    <div class="wg-box">
        <div class="wg-table table-admit-card">
            <ul class="table-title bg-dark-1 flex gap20 mb-14">
                <li>
                    <div class="body-title">S.No.</div>
                </li>
                <li>
                    <div class="body-title">Center Code</div>
                </li>
                <li>
                    <div class="body-title">Session</div>
                </li>
                <li>
                    <div class="body-title">Action</div>
                </li>
            </ul>
            <ul class="flex flex-column">
                @forelse($admitCards as $index => $f)
                <li class="wg-product item-row gap20">
                    <div class="body-text text-main-dark mt-4">
                        {{ $index + 1 }}
                    </div>
                    <div class="body-text text-main-dark mt-4">
                        {{ $f->center_code }}
                    </div>
                    <div class="body-text text-main-dark mt-4">
                        {{ $f->session }}
                    </div>
                    <div class="body-text text-main-dark mt-4">
                        <a href="{{ url('/student/showadmitcard?id=' . $f->stu_id . '&ad_id=' . $f->id) }}" class="btn btn-primary btn-sm" target="_blank">Print Admitcard</a>
                    </div>
                </li>
                @empty
                <li class="wg-product item-row gap20">
                    <div class="body-text text-main-dark mt-4" style="text-align: center; width: 100%;">
                        No admit cards found.
                    </div>
                </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
<!-- /main-content-wrap -->
@endsection