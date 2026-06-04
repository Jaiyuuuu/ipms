@extends('layouts.dashboard')

@section('title', 'HR - IPCR Archives')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>HR Office: IPCR Archives</h1>
            <p>Official records of all final approved Individual Performance Commitment and Review forms.</p>
        </div>

        <table style="width:100%; border-collapse:collapse; margin-top:20px; background:white; box-shadow:0 4px 15px rgba(0,0,0,0.05); border-radius:8px; overflow:hidden;">
            <thead style="background:#2c3e50; color:white;">
                <tr>
                    <div style="margin-bottom: 20px; display: flex; align-items: center;">
            <span style="font-size: 18px; margin-right: 10px;">🔍</span>
            <input type="text" id="tableSearch" onkeyup="filterTable()" placeholder="Search records by name, period, rating, or status..." style="width: 100%; max-width: 400px; padding: 12px 15px; border: 1px solid #bdc3c7; border-radius: 6px; font-size: 14px; outline: none; transition: border-color 0.2s;">
        </div>

        <script>
            function filterTable() {
                const input = document.getElementById("tableSearch");
                const filter = input.value.toLowerCase();
                const table = document.querySelector("table"); // Finds the table on the page
                const tr = table.getElementsByTagName("tr");

                // Loop through all table rows, starting from index 1 (to skip the header row)
                for (let i = 1; i < tr.length; i++) {
                    let row = tr[i];
                    let textContent = row.textContent || row.innerText;
                    
                    if (textContent.toLowerCase().indexOf(filter) > -1) {
                        row.style.display = ""; // Show row
                    } else {
                        row.style.display = "none"; // Hide row
                    }
                }
            }
        </script>
                    <th style="text-align:left; padding:15px;">Faculty</th>
                    <th style="text-align:left; padding:15px;">Period</th>
                    <th style="text-align:left; padding:15px;">Final Rating</th>
                    <th style="text-align:left; padding:15px;">Date Approved</th>
                    <th style="text-align:center; padding:15px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($archivedForms as $form)
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:15px;">
                            <strong>{{ $form->user->name }}</strong><br>
                            <span style="font-size:12px; color:#666;">{{ $form->faculty_department }}</span>
                        </td>
                        <td style="padding:15px;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:15px; font-weight:bold; color:#2f7a4c;">{{ $form->final_rating }}%</td>
                        <td style="padding:15px; color:#555;">{{ optional($form->dean_reviewed_at)->format('M d, Y') }}</td>
                        <td style="padding:15px; text-align:center;">
                            <a href="{{ route('hr.ipcr.show', $form) }}" style="color:#2980b9; font-weight:bold; text-decoration:none;">View File</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#777;">No approved IPCR forms are currently archived.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection