@extends('layouts.dashboard')

@section('title', 'Review IPCR')

@section('content')
    <section class="section content-section active">
        <style>
            .ipcr-table {
                width: 100%;
                border-collapse: collapse;
                min-width: 1100px;
                background: white;
            }

            .ipcr-table thead {
                background: #5c2d2b;
                color: white;
            }

            .ipcr-table th {
                border: 1px solid #ddd;
                padding: 14px 10px;
                text-align: center;
                font-weight: 600;
                font-size: 14px;
            }

            .ipcr-table th:first-child {
                text-align: left;
            }

            .ipcr-table tbody tr {
                border: 1px solid #eee;
            }

            .ipcr-table tbody tr:hover {
                background: #f9f9f9;
            }

            .ipcr-table td {
                border: 1px solid #ddd;
                padding: 12px;
                vertical-align: middle;
            }

            .ipcr-table td:first-child {
                text-align: left;
                padding: 12px;
                vertical-align: top;
            }

            .rating-display {
                width: 100%;
                padding: 10px;
                text-align: center;
                border: 1px solid #ddd;
                border-radius: 4px;
                background: #f5f5f5;
                font-weight: 600;
            }

            .remarks-input {
                width: 100%;
                padding: 12px;
                font-size: 14px;
                border: 1px solid #ddd;
                border-radius: 4px;
                min-height: 60px;
                font-family: Arial, sans-serif;
                resize: vertical;
            }

            .remarks-input:focus {
                outline: none;
                border-color: #5c2d2b;
                box-shadow: 0 0 0 2px rgba(92, 45, 43, 0.1);
            }
        </style>

        <div class="dashboard-top">
            <h1>Review IPCR Submission</h1>
            <p>Review the faculty submission and add remarks on specific rows. Ratings are read-only.</p>
        </div>

        <div style="background:#fff; border:1px solid #ddd; border-radius:16px; padding:24px; margin-bottom:24px;">
            <h2>{{ $form->faculty_name }} ({{ $form->faculty_email }})</h2>
            <p><strong>Period:</strong> {{ $form->period ?? 'N/A' }}</p>
            <p><strong>Date:</strong> {{ optional($form->ratee_date)->format('Y-m-d') ?? 'N/A' }}</p>
            <p><strong>Status:</strong> {{ $form->status }}</p>
            <p><strong>Department:</strong> {{ $form->faculty_department ?? 'N/A' }}</p>
            <p><strong>Position:</strong> {{ $form->faculty_position ?? 'N/A' }}</p>
            <p><strong>Objective Summary:</strong> {{ $form->objective_summary ?? 'Not provided' }}</p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:24px;">
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Core Average</h3>
                <p style="font-size:24px; font-weight:bold; color:#5c2d2b;">{{ number_format($form->core_average, 2) }}</p>
            </div>
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Core Weighted (90%)</h3>
                <p style="font-size:24px; font-weight:bold; color:#5c2d2b;">{{ number_format($form->core_weighted, 2) }}</p>
            </div>
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Support Average</h3>
                <p style="font-size:24px; font-weight:bold; color:#5c2d2b;">{{ number_format($form->support_average, 2) }}</p>
            </div>
            <div style="background:#faf7f7; padding:20px; border-radius:14px;">
                <h3>Support Weighted (10%)</h3>
                <p style="font-size:24px; font-weight:bold; color:#5c2d2b;">{{ number_format($form->support_weighted, 2) }}</p>
            </div>
            <div style="background:#e8d5d0; padding:20px; border-radius:14px;">
                <h3>Final Rating</h3>
                <p style="font-size:28px; font-weight:bold; color:#5c2d2b;">{{ number_format($form->final_rating, 2) }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('head.ipcr.action', $form) }}">
            @csrf

            <div style="margin-bottom:24px; overflow-x:auto;">
                <h2>Core Functions</h2>
                <table class="ipcr-table">
                    <thead>
                        <tr>
                            <th>Major Final Outputs</th>
                            <th style="width: 15%;">Actual Accomplishments</th>
                            <th style="width: 6%;">Q</th>
                            <th style="width: 6%;">E</th>
                            <th style="width: 6%;">T</th>
                            <th style="width: 8%;">Average</th>
                            <th style="width: 25%;">Head Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $coreRows = [
                                'core_1' => 'Physical and documentary preparations pertaining to conduct of trainings and seminars',
                                'core_2' => 'Collection and safekeeping of submission of employee semestral performance evaluation results',
                                'core_3' => 'Safekeeping of awarding and recognition documents',
                                'core_4' => 'Consolidation of SALN',
                                'core_5' => 'Office communications',
                            ];
                        @endphp
                        @foreach($coreRows as $key => $title)
                        <tr>
                            <td>{{ $title }}</td>
                            <td style="font-size:13px;">{{ $form->{$key.'_actual'} ?? 'N/A' }}</td>
                            <td><div class="rating-display">{{ $form->{$key.'_q'} ?? '-' }}</div></td>
                            <td><div class="rating-display">{{ $form->{$key.'_e'} ?? '-' }}</div></td>
                            <td><div class="rating-display">{{ $form->{$key.'_t'} ?? '-' }}</div></td>
                            <td><div class="rating-display">{{ number_format($form->{$key.'_avg'} ?? 0, 2) }}</div></td>
                            <td>
                                <textarea name="{{ $key }}_head_remark" class="remarks-input" placeholder="Add remarks...">{{ old($key.'_head_remark', $form->{$key.'_head_remark'} ?? '') }}</textarea>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-bottom:24px; overflow-x:auto;">
                <h2>Support Functions</h2>
                <table class="ipcr-table">
                    <thead>
                        <tr>
                            <th>Major Final Outputs</th>
                            <th style="width: 15%;">Actual Accomplishments</th>
                            <th style="width: 6%;">Q</th>
                            <th style="width: 6%;">E</th>
                            <th style="width: 6%;">T</th>
                            <th style="width: 8%;">Average</th>
                            <th style="width: 25%;">Head Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $supportRows = [
                                'support_1' => 'Documents for Accreditation',
                                'support_2' => 'Attendance in school activities',
                                'support_3' => 'Attendance in flag raising ceremony',
                                'support_4' => 'Submission of DTR',
                                'support_5' => 'Submission of PDS',
                                'support_6' => 'Submission of SALN',
                            ];
                        @endphp
                        @foreach($supportRows as $key => $title)
                        <tr>
                            <td>{{ $title }}</td>
                            <td style="font-size:13px;">{{ $form->{$key.'_actual'} ?? 'N/A' }}</td>
                            <td><div class="rating-display">{{ $form->{$key.'_q'} ?? '-' }}</div></td>
                            <td><div class="rating-display">{{ $form->{$key.'_e'} ?? '-' }}</div></td>
                            <td><div class="rating-display">{{ $form->{$key.'_t'} ?? '-' }}</div></td>
                            <td><div class="rating-display">{{ number_format($form->{$key.'_avg'} ?? 0, 2) }}</div></td>
                            <td>
                                <textarea name="{{ $key }}_head_remark" class="remarks-input" placeholder="Add remarks...">{{ old($key.'_head_remark', $form->{$key.'_head_remark'} ?? '') }}</textarea>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-bottom:24px;">
                <label><strong>Overall Program Head Remarks</strong></label>
                <textarea name="program_head_remarks" rows="5" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; font-size:14px;">{{ old('program_head_remarks', $form->program_head_remarks) }}</textarea>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="submit" name="decision" value="approve" class="card card-link" style="width:auto; padding:12px 20px; background:#2f7a4c; color:#fff;">Approve & Forward to Dean</button>
                <button type="submit" name="decision" value="reject" class="card card-link" style="width:auto; padding:12px 20px; background:#a63d3d; color:#fff;">Reject Submission</button>
            </div>
        </form>
    </section>
@endsection
