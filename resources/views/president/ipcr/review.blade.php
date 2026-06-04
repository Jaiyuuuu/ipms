@extends('layouts.dashboard')

@section('title', 'President IPCR Review')

@section('content')
    @php
        $coreRows = [
            ['key' => 'core_1', 'title' => 'Physical and documentary preparations pertaining to conduct of trainings and seminars', 'indicator' => 'Ensure 100% training documents/materials are prepared before the conduct of training and documents are properly labelled and filed upon completion.'],
            ['key' => 'core_2', 'title' => 'Collection and safekeeping of submission of employee semestral performance evaluation results', 'indicator' => '100% of faculty performance evaluation are properly filed.'],
            ['key' => 'core_3', 'title' => 'Safekeeping of awarding and recognition documents', 'indicator' => '100% Awarding and Recognition materials and documents are properly filed and kept.'],
            ['key' => 'core_4', 'title' => 'Consolidation of SALN', 'indicator' => '100% of permanent employees have submitted their SALN before May 2025.'],
            ['key' => 'core_5', 'title' => 'Office communications', 'indicator' => '100% of office communications that are being attached with the requested documents were routed within 24 hours.']
        ];
        $supportRows = [
            ['key' => 'support_1', 'title' => 'Meeting Attendance', 'indicator' => '100% attendance to meetings called by the immediate supervisor.'],
            ['key' => 'support_2', 'title' => 'Punctuality', 'indicator' => '0 to 2 times tardy/undertime a month.'],
            ['key' => 'support_3', 'title' => 'Daily Time Record', 'indicator' => 'Timely submission of DTR every month.'],
            ['key' => 'support_4', 'title' => 'Uniform', 'indicator' => 'Regularly wearing of prescribed uniform & ID.'],
            ['key' => 'support_5', 'title' => 'Values', 'indicator' => 'Demonstrate positive values towards work, peers, clients, & supervisor.'],
            ['key' => 'support_6', 'title' => 'Housekeeping', 'indicator' => 'Maintain cleanliness & orderliness of work area.']
        ];
    @endphp
    
    <section class="section content-section active">
        <style>
            .ipcr-table { width: 100%; border-collapse: collapse; min-width: 1100px; background: white; font-size:13px; }
            .ipcr-table thead { background: #5c2d2b; color: white; }
            .ipcr-table th { border: 1px solid #ddd; padding: 12px 8px; text-align: center; font-weight: 600; }
            .ipcr-table th:first-child { text-align: left; }
            .ipcr-table tbody tr { border: 1px solid #eee; }
            .ipcr-table td { border: 1px solid #ddd; padding: 10px; vertical-align: middle; }
            .summary-box { background: #faf7f7; border-left: 4px solid #5c2d2b; padding: 20px; margin-bottom: 30px; border-radius: 4px; }
            .evidence-btn { display:inline-block; padding:6px 12px; background:#2980b9; color:white; border-radius:4px; text-decoration:none; font-size:12px; text-align:center; width:100%; }
        </style>

        <div class="dashboard-top">
            <h1>President Final Review & Approval</h1>
            <p>Second-level endorsement. Review the evidence and the Head's ratings to apply final approval.</p>
        </div>

        <div class="summary-box">
            <h2 style="font-size:18px; margin-bottom:10px;">{{ $form->faculty_name }} ({{ $form->faculty_email }})</h2>
            <p><strong>Evaluation Period:</strong> {{ $form->period ?? 'N/A' }}</p>
            <p><strong>Final Computed Rating:</strong> <span style="font-size:18px; font-weight:bold; color:#2f7a4c;">{{ $form->final_rating }}%</span></p>
            <p style="margin-top:10px; color:#5c2d2b;"><strong>Program Head's Overall Remarks:</strong> {{ $form->program_head_remarks ?? 'No remarks provided.' }}</p>
        </div>

        <form method="POST" action="{{ route('president.ipcr.action', $form) }}">
            @csrf
            @method('PATCH')

            <h2 style="font-size:16px; margin-bottom:12px; color:#5c2d2b;">I. CORE FUNCTIONS</h2>
            <div style="overflow-x:auto; margin-bottom:30px;">
                <table class="ipcr-table">
                    <thead>
                        <tr>
                            <th style="width:20%;">MFOs / PAPs</th>
                            <th style="width:20%;">Actual Accomplishments</th>
                            <th style="width:10%;">Evidence</th>
                            <th style="width:6%;">Q</th>
                            <th style="width:6%;">E</th>
                            <th style="width:6%;">T</th>
                            <th style="width:25%;">Program Head Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coreRows as $row)
                        @php($key = $row['key'])
                        <tr>
                            <td>{{ $row['title'] }}</td>
                            <td><div style="color:#555;">{{ $form->{$key.'_actual'} ?? '-' }}</div></td>
                            <td>
                                @if($form->{$key.'_evidence'})
                                    <a href="{{ asset('storage/' . $form->{$key.'_evidence'}) }}" target="_blank" class="evidence-btn">View File</a>
                                @else
                                    <span style="color:#999; font-size:12px; display:block; text-align:center;">No File</span>
                                @endif
                            </td>
                            <td><div style="text-align:center; font-weight:bold;">{{ $form->{$key.'_q'} ?? '-' }}</div></td>
                            <td><div style="text-align:center; font-weight:bold;">{{ $form->{$key.'_e'} ?? '-' }}</div></td>
                            <td><div style="text-align:center; font-weight:bold;">{{ $form->{$key.'_t'} ?? '-' }}</div></td>
                            <td><div style="color:#555; font-size:12px;">{{ $form->{$key.'_head_remark'} ?? '-' }}</div></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h2 style="font-size:16px; margin-bottom:12px; color:#5c2d2b;">II. SUPPORT FUNCTIONS</h2>
            <div style="overflow-x:auto; margin-bottom:30px;">
                <table class="ipcr-table">
                    <thead>
                        <tr>
                            <th style="width:20%;">MFOs / PAPs</th>
                            <th style="width:20%;">Actual Accomplishments</th>
                            <th style="width:10%;">Evidence</th>
                            <th style="width:6%;">Q</th>
                            <th style="width:6%;">E</th>
                            <th style="width:6%;">T</th>
                            <th style="width:25%;">Program Head Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supportRows as $row)
                        @php($key = $row['key'])
                        <tr>
                            <td>{{ $row['title'] }}</td>
                            <td><div style="color:#555;">{{ $form->{$key.'_actual'} ?? '-' }}</div></td>
                            <td>
                                @if($form->{$key.'_evidence'})
                                    <a href="{{ asset('storage/' . $form->{$key.'_evidence'}) }}" target="_blank" class="evidence-btn">View File</a>
                                @else
                                    <span style="color:#999; font-size:12px; display:block; text-align:center;">No File</span>
                                @endif
                            </td>
                            <td><div style="text-align:center; font-weight:bold;">{{ $form->{$key.'_q'} ?? '-' }}</div></td>
                            <td><div style="text-align:center; font-weight:bold;">{{ $form->{$key.'_e'} ?? '-' }}</div></td>
                            <td><div style="text-align:center; font-weight:bold;">{{ $form->{$key.'_t'} ?? '-' }}</div></td>
                            <td><div style="color:#555; font-size:12px;">{{ $form->{$key.'_head_remark'} ?? '-' }}</div></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-bottom:24px;">
                <label><strong>Final President Remarks (Optional)</strong></label>
                <textarea name="president_remarks" rows="5" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px;">{{ old('president_remarks', $form->president_remarks) }}</textarea>
            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="submit" name="decision" value="approve" style="padding:12px 20px; background:#2f7a4c; color:#fff; border:none; border-radius:6px; cursor:pointer;" onclick="return confirm('Apply final endorsement to this evaluation?')">Apply Final Approval</button>
                <button type="submit" name="decision" value="reject" style="padding:12px 20px; background:#a63d3d; color:#fff; border:none; border-radius:6px; cursor:pointer;" onclick="return confirm('Are you sure you want to reject this submission?')">Reject Submission</button>
            </div>
        </form>
    </section>
@endsection