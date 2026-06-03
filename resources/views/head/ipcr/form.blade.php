@extends('layouts.dashboard')

@section('title', $action === 'create' ? 'Create IPCR' : 'Edit IPCR')

@section('content')
    @php
        $coreRows = [
            [
                'key' => 'core_1',
                'title' => 'Physical and documentary preparations pertaining to conduct of trainings and seminars',
                'indicator' => 'Ensure 100% training documents/materials are prepared before the conduct of training and documents are properly labelled and filed upon completion.',
            ],
            [
                'key' => 'core_2',
                'title' => 'Collection and safekeeping of submission of employee semestral performance evaluation results',
                'indicator' => '100% of faculty performance evaluation are properly filed.',
            ],
            [
                'key' => 'core_3',
                'title' => 'Safekeeping of awarding and recognition documents',
                'indicator' => '100% Awarding and Recognition materials and documents are properly filed and kept.',
            ],
            [
                'key' => 'core_4',
                'title' => 'Consolidation of SALN',
                'indicator' => '100% of permanent employees have submitted their SALN before May 2025.',
            ],
            [
                'key' => 'core_5',
                'title' => 'Office communications',
                'indicator' => '100% of office communications that are being attached with the requested documents were released in 15 minutes with 3 minor errors.',
            ],
        ];

        $supportRows = [
            [
                'key' => 'support_1',
                'title' => 'Documents for Accreditation',
                'indicator' => '100% requested documents gathered and issued within 3 days upon request under normal circumstances.',
            ],
            [
                'key' => 'support_2',
                'title' => 'Attendance in school activities',
                'indicator' => '100% attendance in the University meetings and other school activities.',
            ],
            [
                'key' => 'support_3',
                'title' => 'Attendance in flag raising ceremony',
                'indicator' => 'Attends flag raising ceremony every Monday, 100% complete attendance.',
            ],
            [
                'key' => 'support_4',
                'title' => 'Submission of DTR',
                'indicator' => 'DTR will be submitted to HR Unit on the 5th working day of the succeeding month with complete supporting documents.',
            ],
            [
                'key' => 'support_5',
                'title' => 'Submission of PDS',
                'indicator' => 'PDS will be submitted to the HR Unit before the end of January, 100% accurate.',
            ],
            [
                'key' => 'support_6',
                'title' => 'Submission of SALN',
                'indicator' => 'SALN will be submitted to HR Unit on the last week of March.',
            ],
        ];
    @endphp

    <section class="section content-section active">
        <style>
            input[type=number].row-rating {
                -moz-appearance: textfield;
                appearance: textfield;
                color: #000 !important;
                background-color: #fff !important;
            }
            input[type=number].row-rating::placeholder {
                color: #999;
            }
            input[type=number].row-rating::-webkit-outer-spin-button,
            input[type=number].row-rating::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            /* Enhanced table styling */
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

            .ipcr-table th:nth-child(2),
            .ipcr-table th:nth-child(3) {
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
                width: 18%;
                text-align: left;
                padding: 12px;
                vertical-align: top;
            }

            .ipcr-table td:nth-child(2) {
                width: 22%;
                text-align: left;
                vertical-align: top;
            }

            .ipcr-table td:nth-child(3) {
                width: 18%;
                text-align: left;
                vertical-align: top;
            }

            /* Rating input boxes - larger and more clickable */
            .rating-input {
                width: 100%;
                padding: 14px 10px;
                font-size: 16px;
                font-weight: 600;
                text-align: center;
                border: 2px solid #ddd;
                border-radius: 6px;
                transition: all 0.3s ease;
                background-color: #fff;
                color: #000;
            }

            .rating-input:hover {
                border-color: #5c2d2b;
                box-shadow: 0 2px 6px rgba(92, 45, 43, 0.1);
            }

            .rating-input:focus {
                outline: none;
                border-color: #5c2d2b;
                box-shadow: 0 0 0 3px rgba(92, 45, 43, 0.1);
            }

            /* Remarks and actual accomplishments inputs */
            .text-input {
                width: 100%;
                padding: 12px;
                font-size: 14px;
                border: 1px solid #ddd;
                border-radius: 4px;
                transition: all 0.3s ease;
            }

            .text-input:focus {
                outline: none;
                border-color: #5c2d2b;
                box-shadow: 0 0 0 2px rgba(92, 45, 43, 0.05);
            }

            /* Enhanced textarea styling for accomplishments and remarks */
            .textarea-large {
                width: 100%;
                min-height: 80px;
                padding: 14px;
                font-size: 14px;
                font-family: 'Segoe UI', sans-serif;
                line-height: 1.6;
                border: 2px solid #ddd;
                border-radius: 6px;
                transition: all 0.3s ease;
                background-color: #fff;
                color: #333;
                resize: vertical;
                box-sizing: border-box;
                overflow-y: auto;
            }

            .textarea-large:hover {
                border-color: #5c2d2b;
                box-shadow: 0 2px 6px rgba(92, 45, 43, 0.1);
            }

            .textarea-large:focus {
                outline: none;
                border-color: #5c2d2b;
                box-shadow: 0 0 0 3px rgba(92, 45, 43, 0.1);
            }

            /* Prevent scrollbar issues */
            .textarea-large::-webkit-scrollbar {
                width: 8px;
            }

            .textarea-large::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 4px;
            }

            .textarea-large::-webkit-scrollbar-thumb {
                background: #5c2d2b;
                border-radius: 4px;
            }

            .textarea-large::-webkit-scrollbar-thumb:hover {
                background: #7a4441;
            }

            .average-display {
                width: 100%;
                padding: 14px 10px;
                font-size: 16px;
                font-weight: 600;
                text-align: center;
                border: 2px solid #ddd;
                border-radius: 6px;
                background: #f5f5f5;
                color: #5c2d2b;
            }

            /* Rating columns container */
            .rating-columns {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 2px;
            }

            .rating-columns td {
                flex: 1;
                min-width: 60px;
                padding: 10px 5px;
            }

            .remarks-column {
                width: 16%;
                text-align: left;
            }

            /* Adjust table cell padding for larger textareas */
            .ipcr-table td:nth-child(3),
            .ipcr-table td:last-child {
                padding: 10px 8px;
            }
        </style>
        <div class="dashboard-top">
            <h1>{{ $action === 'create' ? 'Create IPCR Form' : 'Edit IPCR Form' }}</h1>
            <p>Fill in the detailed IPCR form. Submit when ready for Program Head review.</p>
        </div>

        @if($errors->any())
            <div class="alert error" style="margin-bottom:20px;">
                <ul style="margin:0; padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $action === 'create' ? route('faculty.ipcr.store') : route('faculty.ipcr.update', $form) }}">
            @csrf
            @if($action === 'edit')
                @method('PUT')
            @endif

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
                <div>
                    <label><strong>Ratee</strong></label>
                    <input type="text" value="{{ Auth::user()->name }}" disabled style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Date</strong></label>
                    <input type="date" name="ratee_date" value="{{ old('ratee_date', optional($form->ratee_date)->format('Y-m-d')) }}" style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Period</strong></label>
                    <input type="text" name="period" value="{{ old('period', $form->period) }}" placeholder="e.g. Q2 2026" required style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Department / Unit</strong></label>
                    <input type="text" name="faculty_department" value="{{ old('faculty_department', $form->faculty_department) }}" placeholder="e.g. College of Arts" style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Position</strong></label>
                    <input type="text" name="faculty_position" value="{{ old('faculty_position', $form->faculty_position) }}" placeholder="e.g. Faculty Member" style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Objective Summary</strong></label>
                    <textarea name="objective_summary" rows="4" style="width:100%; padding:10px;">{{ old('objective_summary', $form->objective_summary) }}</textarea>
                </div>
            </div>

            <div style="margin-bottom:24px; overflow-x:auto;">
                <h2>Core Functions</h2>
                <table class="ipcr-table">
                    <thead>
                        <tr>
                            <th>Major Final Outputs</th>
                            <th>Success Indicator</th>
                            <th>Actual Accomplishments</th>
                            <th style="width: 8%;">Q</th>
                            <th style="width: 8%;">E</th>
                            <th style="width: 8%;">T</th>
                            <th style="width: 10%;">Average</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coreRows as $row)
                            @php($key = $row['key'])
                            <tr>
                                <td>{{ $row['title'] }}</td>
                                <td>{{ $row['indicator'] }}</td>
                                <td>
                                    <textarea name="{{ $key }}_actual" class="textarea-large" rows="3">{{ old("{$key}_actual", $form->{$key . '_actual'}) }}</textarea>
                                </td>
                                <td>
                                    <input
                                        id="{{ $key }}_q"
                                        class="rating-input"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[1-5]"
                                        maxlength="1"
                                        placeholder="1-5"
                                        name="{{ $key }}_q"
                                        value="{{ old("{$key}_q", $form->{$key . '_q'}) }}"
                                        required
                                    />
                                </td>
                                <td>
                                    <input
                                        id="{{ $key }}_e"
                                        class="rating-input"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[1-5]"
                                        maxlength="1"
                                        placeholder="1-5"
                                        name="{{ $key }}_e"
                                        value="{{ old("{$key}_e", $form->{$key . '_e'}) }}"
                                        required
                                    />
                                </td>
                                <td>
                                    <input
                                        id="{{ $key }}_t"
                                        class="rating-input"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[1-5]"
                                        maxlength="1"
                                        placeholder="1-5"
                                        name="{{ $key }}_t"
                                        value="{{ old("{$key}_t", $form->{$key . '_t'}) }}"
                                        required
                                    />
                                </td>
                                <td>
                                    <input id="{{ $key }}_avg" type="text" name="{{ $key }}_avg" value="{{ old("{$key}_avg", $form->{$key . '_avg'}) }}" readonly class="average-display" />
                                </td>
                                <td class="remarks-column">
                                    <textarea name="{{ $key }}_remark" class="textarea-large" rows="3">{{ old("{$key}_remark", $form->{$key . '_remark'}) }}</textarea>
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
                            <th>Success Indicator</th>
                            <th>Actual Accomplishments</th>
                            <th style="width: 8%;">Q</th>
                            <th style="width: 8%;">E</th>
                            <th style="width: 8%;">T</th>
                            <th style="width: 10%;">Average</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supportRows as $row)
                            @php($key = $row['key'])
                            <tr>
                                <td>{{ $row['title'] }}</td>
                                <td>{{ $row['indicator'] }}</td>
                                <td>
                                    <textarea name="{{ $key }}_actual" class="textarea-large" rows="3">{{ old("{$key}_actual", $form->{$key . '_actual'}) }}</textarea>
                                </td>
                                <td>
                                    <input
                                        id="{{ $key }}_q"
                                        class="rating-input"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[1-5]"
                                        maxlength="1"
                                        placeholder="1-5"
                                        name="{{ $key }}_q"
                                        value="{{ old("{$key}_q", $form->{$key . '_q'}) }}"
                                        required
                                    />
                                </td>
                                <td>
                                    <input
                                        id="{{ $key }}_e"
                                        class="rating-input"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[1-5]"
                                        maxlength="1"
                                        placeholder="1-5"
                                        name="{{ $key }}_e"
                                        value="{{ old("{$key}_e", $form->{$key . '_e'}) }}"
                                        required
                                    />
                                </td>
                                <td>
                                    <input
                                        id="{{ $key }}_t"
                                        class="rating-input"
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[1-5]"
                                        maxlength="1"
                                        placeholder="1-5"
                                        name="{{ $key }}_t"
                                        value="{{ old("{$key}_t", $form->{$key . '_t'}) }}"
                                        required
                                    />
                                </td>
                                <td>
                                    <input id="{{ $key }}_avg" type="text" name="{{ $key }}_avg" value="{{ old("{$key}_avg", $form->{$key . '_avg'}) }}" readonly class="average-display" />
                                </td>
                                <td class="remarks-column">
                                    <textarea name="{{ $key }}_remark" class="textarea-large" rows="3">{{ old("{$key}_remark", $form->{$key . '_remark'}) }}</textarea>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:24px;">
                <div>
                    <label><strong>Core Average</strong></label>
                    <input id="core_average" type="text" name="core_average" value="{{ old('core_average', $form->core_average) }}" readonly style="width:100%; padding:10px; background:#f5f5f5;" />
                </div>
                <div>
                    <label><strong>Core Weighted (90%)</strong></label>
                    <input id="core_weighted" type="text" name="core_weighted" value="{{ old('core_weighted', $form->core_weighted) }}" readonly style="width:100%; padding:10px; background:#f5f5f5;" />
                </div>
                <div>
                    <label><strong>Support Average</strong></label>
                    <input id="support_average" type="text" name="support_average" value="{{ old('support_average', $form->support_average) }}" readonly style="width:100%; padding:10px; background:#f5f5f5;" />
                </div>
                <div>
                    <label><strong>Support Weighted (10%)</strong></label>
                    <input id="support_weighted" type="text" name="support_weighted" value="{{ old('support_weighted', $form->support_weighted) }}" readonly style="width:100%; padding:10px; background:#f5f5f5;" />
                </div>
                <div>
                    <label><strong>Final Rating</strong></label>
                    <input id="final_rating" type="text" name="final_rating" value="{{ old('final_rating', $form->final_rating) }}" readonly style="width:100%; padding:10px; background:#f5f5f5;" />
                </div>
            </div>

            <div style="margin-bottom:24px;">
                <h2>Comments and Recommendations</h2>
                <textarea name="faculty_comments" rows="5" style="width:100%; padding:10px;">{{ old('faculty_comments', $form->faculty_comments) }}</textarea>
            </div>

            <div style="margin-bottom:24px; display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div>
                    <label><strong>Discussed with</strong></label>
                    <input type="text" name="discussed_with" value="{{ old('discussed_with', $form->discussed_with) }}" style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Date</strong></label>
                    <input type="date" name="discussed_date" value="{{ old('discussed_date', optional($form->discussed_date)->format('Y-m-d')) }}" style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Assessed by</strong></label>
                    <input type="text" name="assessed_by" value="{{ old('assessed_by', $form->assessed_by) }}" style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Date</strong></label>
                    <input type="date" name="assessed_date" value="{{ old('assessed_date', optional($form->assessed_date)->format('Y-m-d')) }}" style="width:100%; padding:10px;" />
                </div>
                <div>
                    <label><strong>Final Rating Date</strong></label>
                    <input type="date" name="final_rating_date" value="{{ old('final_rating_date', optional($form->final_rating_date)->format('Y-m-d')) }}" style="width:100%; padding:10px;" />
                </div>
            </div>

            <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                <button type="submit" name="save_type" value="draft" class="card card-link" style="width:auto; padding:12px 20px;">Save Draft</button>
                <button type="submit" name="save_type" value="submit" class="card card-link" style="width:auto; padding:12px 20px; background:#5c2d2b; color:#fff;">Submit for Approval</button>
                <span style="color:#666;">Once submitted, your IPCR will move to the Program Head review queue.</span>
            </div>
        </form>

        <script>
            // Core and Support rows configuration
            const coreRows = ['core_1', 'core_2', 'core_3', 'core_4', 'core_5'];
            const supportRows = ['support_1', 'support_2', 'support_3', 'support_4', 'support_5', 'support_6'];

            // Function to calculate average for a row (Q, E, T)
            function calculateRowAverage(rowKey) {
                const qInput = document.getElementById(`${rowKey}_q`);
                const eInput = document.getElementById(`${rowKey}_e`);
                const tInput = document.getElementById(`${rowKey}_t`);
                const avgInput = document.getElementById(`${rowKey}_avg`);

                if (qInput && eInput && tInput && avgInput) {
                    const q = parseFloat(qInput.value) || 0;
                    const e = parseFloat(eInput.value) || 0;
                    const t = parseFloat(tInput.value) || 0;

                    if (q > 0 && e > 0 && t > 0) {
                        const average = ((q + e + t) / 3) * 20;
                        avgInput.value = average.toFixed(2);
                    } else {
                        avgInput.value = '';
                    }
                }
            }

            // Function to calculate total average (Core and Support)
            function calculateTotalAverages() {
                const calculateCategoryAverage = (rows) => {
                    const averages = [];
                    rows.forEach(rowKey => {
                        const avgInput = document.getElementById(`${rowKey}_avg`);
                        if (avgInput && avgInput.value) {
                            averages.push(parseFloat(avgInput.value));
                        }
                    });
                    return averages.length > 0 ? (averages.reduce((a, b) => a + b) / averages.length).toFixed(2) : 0;
                };

                const coreAvg = calculateCategoryAverage(coreRows);
                const supportAvg = calculateCategoryAverage(supportRows);
                const coreWeighted = (coreAvg * 0.9).toFixed(2);
                const supportWeighted = (supportAvg * 0.1).toFixed(2);
                const finalRating = (parseFloat(coreWeighted) + parseFloat(supportWeighted)).toFixed(2);

                document.getElementById('core_average').value = coreAvg;
                document.getElementById('core_weighted').value = coreWeighted;
                document.getElementById('support_average').value = supportAvg;
                document.getElementById('support_weighted').value = supportWeighted;
                document.getElementById('final_rating').value = finalRating;
            }

            // Attach event listeners to all rating inputs
            const allRows = [...coreRows, ...supportRows];
            allRows.forEach(rowKey => {
                ['q', 'e', 't'].forEach(aspect => {
                    const input = document.getElementById(`${rowKey}_${aspect}`);
                    if (input) {
                        input.addEventListener('input', () => {
                            calculateRowAverage(rowKey);
                            calculateTotalAverages();
                        });
                    }
                });
            });

            // Initialize averages on page load
            document.addEventListener('DOMContentLoaded', () => {
                allRows.forEach(rowKey => {
                    calculateRowAverage(rowKey);
                });
                calculateTotalAverages();
            });
        </script>
    </section>
@endsection
