@extends('admin.master')

@section('content')
    <style>
        .admit-wrapper {
            max-width: 90%;
            margin: 30px auto;
            font-family: Calibri, Arial, sans-serif;
            position: relative;
        }

        .admit-frame {
            width: 100%;
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
        }

        .admit-content {
            position: relative;
            z-index: 1;
            padding: 30px 70px 30px 70px;
            background-image: url('{{ asset('admin/assets/images/admit-card-bg.jpg') }}');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            min-height: 1050px;
        }

        .inst-name {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #00796b;
            text-transform: uppercase;
            line-height: 1.4;
            padding-top: 18px;
        }

        .admit-title {
            text-align: center;
            font-size: 19px;
            font-weight: bold;
            color: #984806;
            margin: 6px 0 16px 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .info-table td {
            padding: 3px 6px;
            vertical-align: top;
            font-size: 14px;
            border: none;
            line-height: 1.8;
        }

        .label {
            font-weight: bold;
            color: #222;
            white-space: nowrap;
        }

        .value {
            color: #984806;
        }

        .colon {
            color: #222;
            padding: 0 4px;
        }

        .photo-td {
            width: 120px;
            text-align: center;
            vertical-align: top;
            border: 1px solid #aaa;
            padding: 6px !important;
        }

        .photo-td img {
            width: 108px;
            height: 128px;
            object-fit: cover;
            border: 1px solid #ccc;
            display: block;
        }

        .papers-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 28px;
            font-size: 13px;
        }

        .papers-table th {
            border-top: 1.5px solid #555;
            border-bottom: 1.5px solid #555;
            padding: 5px 10px;
            text-align: center;
            color: #984806;
            font-weight: bold;
            background: transparent;
        }

        .papers-table td {
            border-bottom: 1px solid #ccc;
            padding: 5px 10px;
            text-align: center;
            color: #984806;
        }

        .sig-table {
            width: 100%;
            margin-top: 50px;
            font-size: 12px;
        }

        .sig-table td {
            padding: 4px 6px;
            vertical-align: bottom;
        }

        .sig-label {
            color: #984806;
            font-size: 11px;
        }

        .controller-label {
            font-size: 14px;
            font-weight: bold;
            color: #222;
            text-align: right;
        }

        .instructions {
            margin-top: 22px;
            font-size: 12.5px;
            line-height: 1.9;
            color: #111;
        }

        .instructions strong {
            font-size: 13px;
            display: block;
            margin-bottom: 4px;
        }

        .instructions ol {
            margin: 0;
            padding-left: 18px;
        }

        .btn-print {
            display: inline-block;
            padding: 8px 16px;
            background: #111;
            color: #fff;
            border: none;
            cursor: pointer;
            margin-top: 16px;
            font-size: 14px;
        }

        @media print {

            body {
                margin: 0;
                padding: 0;
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .admit-wrapper {
                width: 100%;
                max-width: 100%;
                margin: 0;
            }

            .admit-content {
                width: 100%;
                margin: 0;
                padding: 30px 70px;
                background-image: url('{{ asset("admin/assets/images/admit-card-bg.jpg") }}') !important;
                background-size: 100% 100%;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        .info-table td.label {
            padding-left: 30px;
        }
    </style>

    <div class="admit-wrapper">
        <div class="admit-content" id="printableArea">

            {{-- Institute Header --}}
            <div class="inst-name">
                Share Knowledge Institute of IT and Management
            </div>
            <div class="admit-title">Admit Card</div>

            {{-- Student Info --}}
            <table class="info-table">
                <tr>
                    {{-- Photo --}}
                    <td class="photo-td" rowspan="10">
                        @if(!empty($student->image) && file_exists(public_path('upload/' . $student->image)))
                            <img src="{{ asset('upload/' . $student->image) }}" alt="Student Photo">
                        @else
                            <img src="{{ asset('admin/assets/images/users/avatar-1.jpg') }}" alt="Student Photo">
                        @endif
                    </td>
                    <td class="label">Name Mr.</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $student->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Father (S/O)</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $student->father ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">DOB</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $student->dob ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Roll. No.</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $student->stu_id ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Course</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $student->course ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td colspan="3" style="padding:0; height:6px;"></td>
                </tr>
                <tr>
                    <td class="label">Centre Code</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $admitCard->center_code ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Examination Centre</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $admitCard->exam_add ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td colspan="3" style="padding:0; height:6px;"></td>
                </tr>
                <tr>
                    <td class="label">Exam Date</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $admitCard->exam_date ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td class="label">Exam Time</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $admitCard->exam_time ?? 'N/A' }}</td>
                </tr>
            </table>

            {{-- Papers Table --}}
            <table class="papers-table">
                <tr>
                    <th width="80">S. No.</th>
                    <th width="140">Paper Code</th>
                    <th>Title of Paper</th>
                </tr>

            </table>

            {{-- Signature Row --}}
            <table class="sig-table">
                <tr>
                    <td width="33%" style="text-align:left;">
                        <br>
                        <span class="sig-label">(Signature of the Candidate)</span>
                    </td>
                    <td width="33%" style="text-align:center;">
                        <br>
                        <span class="sig-label">(Signature of the Center)</span>
                    </td>
                    <td width="33%" class="controller-label">
                        {{-- Seal if available --}}
                        @if(file_exists(public_path('upload/36058Share Knowledge Institute of and It Mohar .png')))
                            <div style="text-align: right;">
                                <img src="{{ asset('upload/36058Share Knowledge Institute of and It Mohar .png') }}"
                                    style="height:109px; opacity:0.85;">
                            </div>
                        @endif
                        Controller of Examinations
                    </td>
                </tr>
            </table>

            {{-- Instructions --}}
            <div class="instructions">
                <strong>IMPORTANT INSTRUCTIONS FOR CANDIDATES:</strong>
                <ol>
                    <li>Please ensure that your latest passport size, colour photograph is pasted on the Admit Card at the
                        place provided for before appearing for the Exam.</li>
                    <li>No candidate shall be permitted to enter after the Gate Closing Time.</li>
                    <li>No candidate shall be permitted to leave the Examination Room/Hall before the end of the
                        examination.</li>
                    <li>On completion of the examination, please wait for instructions from Invigilator and do not get up
                        from your seat until advised. The candidates will be permitted to move out one at a time only.</li>
                    <li>All candidates are required to download and carefully read the Instructions.</li>
                    <li>If religion/customs require you to wear specific attire, please visit centre early for thorough
                        checking.</li>
                </ol>
            </div>

        </div>{{-- end printableArea --}}

        <div class="no-print" style="text-align:center; margin-top:10px;">
            <button type="button" onclick="printDiv()" class="btn-print">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>

    <script>
        function printDiv() {
            window.print();
        }
    </script>
@endsection